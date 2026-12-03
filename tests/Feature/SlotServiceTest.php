<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Models\SlotTutup;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlotServiceTest extends TestCase
{
    use RefreshDatabase;

    private SlotService $service;
    private Layanan $mandi;      // 60 menit
    private Layanan $lengkap;    // 120 menit
    private Carbon $tanggal;     // 2026-12-10

    protected function setUp(): void
    {
        parent::setUp();

        // "Sekarang" dibekukan di pagi hari 3 Desember 2026
        Carbon::setTestNow('2026-12-03 08:00:00');

        Pengaturan::create([
            'jam_buka' => '09:00',
            'jam_tutup' => '17:00',
            'jumlah_groomer' => 2,
            'batas_batal_jam' => 3,
        ]);

        $this->mandi = Layanan::create(['nama' => 'Mandi Biasa', 'harga' => 50000, 'durasi_menit' => 60]);
        $this->lengkap = Layanan::create(['nama' => 'Grooming Lengkap', 'harga' => 120000, 'durasi_menit' => 120]);

        $this->tanggal = Carbon::parse('2026-12-10');
        $this->service = new SlotService();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function buatBooking(string $mulai, string $selesai, string $status = 'terkonfirmasi', ?Carbon $tanggal = null): Booking
    {
        static $n = 0;
        $n++;

        return Booking::create([
            'kode' => 'GRM-T' . str_pad((string) $n, 3, '0', STR_PAD_LEFT),
            'nama_kucing' => 'Kucing ' . $n,
            'owner' => 'Owner ' . $n,
            'ras' => 'Domestik',
            'layanan_id' => $this->mandi->id,
            'tanggal' => ($tanggal ?? $this->tanggal)->toDateString(),
            'jam_mulai' => $mulai,
            'jam_selesai' => $selesai,
            'no_wa' => '6281200000000',
            'status' => $status,
        ]);
    }

    public function test_jam_kosong_tersedia(): void
    {
        $this->assertTrue($this->service->tersedia($this->tanggal, '09:00', $this->mandi));
        $this->assertTrue($this->service->tersedia($this->tanggal, '12:30', $this->mandi));
    }

    public function test_daftar_slot_tiap_30_menit(): void
    {
        $slot = $this->service->slotUntuk($this->tanggal, $this->mandi);

        $this->assertCount(16, $slot); // 09:00 sampai 16:30
        $this->assertSame('09:00', $slot[0]['jam']);
        $this->assertSame('09:30', $slot[1]['jam']);
        $this->assertSame('16:30', $slot[15]['jam']);
        $this->assertTrue($slot[0]['tersedia']);
    }

    public function test_jam_penuh_karena_groomer_habis(): void
    {
        $this->buatBooking('10:00:00', '11:00:00');
        $this->buatBooking('10:00:00', '11:00:00');

        $this->assertTrue($this->service->tersedia($this->tanggal, '09:00', $this->mandi));  // selesai pas 10:00
        $this->assertFalse($this->service->tersedia($this->tanggal, '09:30', $this->mandi)); // menabrak 10:00 sampai 10:30
        $this->assertFalse($this->service->tersedia($this->tanggal, '10:00', $this->mandi));
        $this->assertFalse($this->service->tersedia($this->tanggal, '10:30', $this->mandi));
        $this->assertTrue($this->service->tersedia($this->tanggal, '11:00', $this->mandi));  // contoh di PRD
    }

    public function test_satu_booking_masih_menyisakan_satu_groomer(): void
    {
        $this->buatBooking('10:00:00', '11:00:00');

        $this->assertTrue($this->service->tersedia($this->tanggal, '10:00', $this->mandi));
    }

    public function test_layanan_panjang_memperhitungkan_durasi(): void
    {
        $this->buatBooking('11:00:00', '12:00:00');
        $this->buatBooking('11:00:00', '12:00:00');

        // Grooming Lengkap 120 menit mulai 10:00 selesai 12:00, menabrak 11:00 sampai 12:00
        $this->assertFalse($this->service->tersedia($this->tanggal, '10:00', $this->lengkap));
        // Mulai 09:00 selesai 11:00, aman
        $this->assertTrue($this->service->tersedia($this->tanggal, '09:00', $this->lengkap));
    }

    public function test_tidak_boleh_melewati_jam_tutup(): void
    {
        $this->assertTrue($this->service->tersedia($this->tanggal, '16:00', $this->mandi));   // selesai 17:00 pas
        $this->assertFalse($this->service->tersedia($this->tanggal, '16:30', $this->mandi));  // selesai 17:30
        $this->assertTrue($this->service->tersedia($this->tanggal, '15:00', $this->lengkap)); // selesai 17:00 pas
        $this->assertFalse($this->service->tersedia($this->tanggal, '15:30', $this->lengkap));
    }

    public function test_slot_yang_ditutup_admin_tidak_tersedia(): void
    {
        SlotTutup::create([
            'tanggal' => $this->tanggal->toDateString(),
            'jam_mulai' => '12:00',
            'jam_selesai' => '14:00',
            'alasan' => 'Libur sebentar',
        ]);

        $this->assertTrue($this->service->tersedia($this->tanggal, '11:00', $this->mandi));  // selesai pas 12:00
        $this->assertFalse($this->service->tersedia($this->tanggal, '11:30', $this->mandi));
        $this->assertFalse($this->service->tersedia($this->tanggal, '13:30', $this->mandi));
        $this->assertTrue($this->service->tersedia($this->tanggal, '14:00', $this->mandi));
    }

    public function test_slot_tutup_hanya_berlaku_di_tanggalnya(): void
    {
        SlotTutup::create([
            'tanggal' => '2026-12-11',
            'jam_mulai' => '09:00',
            'jam_selesai' => '17:00',
        ]);

        $this->assertTrue($this->service->tersedia($this->tanggal, '10:00', $this->mandi));
    }

    public function test_booking_dibatalkan_tidak_dihitung(): void
    {
        $this->buatBooking('10:00:00', '11:00:00', 'dibatalkan');
        $this->buatBooking('10:00:00', '11:00:00', 'dibatalkan');

        $this->assertTrue($this->service->tersedia($this->tanggal, '10:00', $this->mandi));
    }

    public function test_booking_selesai_tetap_dihitung(): void
    {
        $this->buatBooking('10:00:00', '11:00:00', 'selesai');
        $this->buatBooking('10:00:00', '11:00:00', 'terkonfirmasi');

        $this->assertFalse($this->service->tersedia($this->tanggal, '10:00', $this->mandi));
    }

    public function test_booking_di_tanggal_lain_tidak_memengaruhi(): void
    {
        $lain = Carbon::parse('2026-12-11');
        $this->buatBooking('10:00:00', '11:00:00', 'terkonfirmasi', $lain);
        $this->buatBooking('10:00:00', '11:00:00', 'terkonfirmasi', $lain);

        $this->assertTrue($this->service->tersedia($this->tanggal, '10:00', $this->mandi));
    }

    public function test_jam_yang_sudah_lewat_hari_ini_tidak_tersedia(): void
    {
        Carbon::setTestNow('2026-12-10 10:15:00');

        $this->assertFalse($this->service->tersedia($this->tanggal, '09:00', $this->mandi));
        $this->assertFalse($this->service->tersedia($this->tanggal, '10:00', $this->mandi));
        $this->assertTrue($this->service->tersedia($this->tanggal, '10:30', $this->mandi));
    }

    public function test_tanggal_lampau_tidak_tersedia(): void
    {
        $kemarin = Carbon::parse('2026-12-02');

        $this->assertFalse($this->service->tersedia($kemarin, '10:00', $this->mandi));
    }

    public function test_slot_untuk_menandai_jam_penuh(): void
    {
        $this->buatBooking('10:00:00', '11:00:00');
        $this->buatBooking('10:00:00', '11:00:00');

        $slot = collect($this->service->slotUntuk($this->tanggal, $this->mandi))->keyBy('jam');

        $this->assertTrue($slot['09:00']['tersedia']);
        $this->assertFalse($slot['09:30']['tersedia']);
        $this->assertFalse($slot['10:00']['tersedia']);
        $this->assertFalse($slot['10:30']['tersedia']);
        $this->assertTrue($slot['11:00']['tersedia']);
    }

    // ---------- Endpoint /slot ----------

    public function test_endpoint_slot_mengembalikan_json(): void
    {
        $this->buatBooking('10:00:00', '11:00:00');
        $this->buatBooking('10:00:00', '11:00:00');

        $response = $this->getJson('/slot?tanggal=2026-12-10&layanan_id=' . $this->mandi->id);

        $response->assertOk()
            ->assertJsonPath('tanggal', '2026-12-10')
            ->assertJsonStructure(['tanggal', 'slot' => [['jam', 'tersedia']]])
            ->assertJsonPath('slot.0.jam', '09:00')
            ->assertJsonPath('slot.0.tersedia', true)
            ->assertJsonPath('slot.2.jam', '10:00')
            ->assertJsonPath('slot.2.tersedia', false);
    }

    public function test_endpoint_menolak_tanggal_lampau(): void
    {
        $this->getJson('/slot?tanggal=2026-12-02&layanan_id=' . $this->mandi->id)
            ->assertStatus(422)
            ->assertJsonValidationErrors('tanggal');
    }

    public function test_endpoint_menolak_tanggal_tidak_valid(): void
    {
        $this->getJson('/slot?tanggal=bukan-tanggal&layanan_id=' . $this->mandi->id)
            ->assertStatus(422)
            ->assertJsonValidationErrors('tanggal');
    }

    public function test_endpoint_menolak_layanan_tidak_ada(): void
    {
        $this->getJson('/slot?tanggal=2026-12-10&layanan_id=999')
            ->assertStatus(422)
            ->assertJsonValidationErrors('layanan_id');
    }

    public function test_endpoint_menolak_layanan_nonaktif(): void
    {
        $this->mandi->update(['aktif' => false]);

        $this->getJson('/slot?tanggal=2026-12-10&layanan_id=' . $this->mandi->id)
            ->assertStatus(422)
            ->assertJsonValidationErrors('layanan_id');
    }
}
