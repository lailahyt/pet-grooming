<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CekBatalBookingTest extends TestCase
{
    use RefreshDatabase;

    private Layanan $mandi;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-03 08:00:00');

        Pengaturan::create([
            'jam_buka' => '09:00',
            'jam_tutup' => '17:00',
            'jumlah_groomer' => 2,
            'batas_batal_jam' => 3,
        ]);

        $this->mandi = Layanan::create(['nama' => 'Mandi Biasa', 'harga' => 50000, 'durasi_menit' => 60]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Booking tanggal 2026-12-10 pukul 10:00 sampai 11:00. */
    private function buatBooking(string $kode = 'GRM-TEST', string $status = 'terkonfirmasi'): Booking
    {
        return Booking::create([
            'kode' => $kode,
            'nama_kucing' => 'Mochi',
            'owner' => 'Rina',
            'ras' => 'Persia',
            'layanan_id' => $this->mandi->id,
            'tanggal' => '2026-12-10',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'no_wa' => '6281234567890',
            'status' => $status,
        ]);
    }

    public function test_cek_booking_berhasil(): void
    {
        $this->buatBooking();

        $this->post('/cek-booking', ['kode' => 'GRM-TEST', 'no_wa' => '6281234567890'])
            ->assertOk()
            ->assertSee('GRM-TEST')
            ->assertSee('Mochi')
            ->assertSee('Terkonfirmasi')
            ->assertSee('Batalkan Booking');
    }

    public function test_cek_dengan_format_nomor_dan_huruf_kecil(): void
    {
        $this->buatBooking();

        $this->post('/cek-booking', ['kode' => ' grm-test ', 'no_wa' => '0812-3456-7890'])
            ->assertOk()
            ->assertSee('Mochi');
    }

    public function test_cek_nomor_salah_menampilkan_pesan_umum(): void
    {
        $this->buatBooking();

        $this->post('/cek-booking', ['kode' => 'GRM-TEST', 'no_wa' => '081200000000'])
            ->assertRedirect('/cek-booking')
            ->assertSessionHasErrors(['umum' => 'Booking tidak ditemukan.']);
    }

    public function test_cek_kode_tidak_ada_pesannya_sama(): void
    {
        $this->buatBooking();

        $this->post('/cek-booking', ['kode' => 'GRM-ZZZZ', 'no_wa' => '6281234567890'])
            ->assertRedirect('/cek-booking')
            ->assertSessionHasErrors(['umum' => 'Booking tidak ditemukan.']);
    }

    public function test_cek_wajib_diisi(): void
    {
        $this->post('/cek-booking', [])->assertSessionHasErrors(['kode', 'no_wa']);
    }

    public function test_batal_berhasil(): void
    {
        $b = $this->buatBooking();

        $this->post('/booking/GRM-TEST/batal', ['no_wa' => '0812 3456 7890'])
            ->assertOk()
            ->assertSee('berhasil dibatalkan')
            ->assertSee('Dibatalkan');

        $this->assertSame('dibatalkan', $b->fresh()->status);
    }

    public function test_batal_tepat_di_batas_3_jam_masih_boleh(): void
    {
        $b = $this->buatBooking();
        Carbon::setTestNow('2026-12-10 07:00:00'); // tepat 3 jam sebelum 10:00

        $this->post('/booking/GRM-TEST/batal', ['no_wa' => '6281234567890'])->assertOk();

        $this->assertSame('dibatalkan', $b->fresh()->status);
    }

    public function test_batal_melewati_batas_jam_ditolak(): void
    {
        $b = $this->buatBooking();
        Carbon::setTestNow('2026-12-10 07:01:00'); // kurang dari 3 jam

        $this->post('/booking/GRM-TEST/batal', ['no_wa' => '6281234567890'])
            ->assertOk()
            ->assertSee('hubungi admin');

        $this->assertSame('terkonfirmasi', $b->fresh()->status);
    }

    public function test_batal_nomor_wa_salah_ditolak(): void
    {
        $b = $this->buatBooking();

        $this->post('/booking/GRM-TEST/batal', ['no_wa' => '081299999999'])
            ->assertRedirect('/cek-booking')
            ->assertSessionHasErrors('umum');

        $this->assertSame('terkonfirmasi', $b->fresh()->status);
    }

    public function test_booking_yang_sudah_dibatalkan_tidak_diproses_lagi(): void
    {
        $this->buatBooking('GRM-TEST', 'dibatalkan');

        $this->post('/booking/GRM-TEST/batal', ['no_wa' => '6281234567890'])
            ->assertOk()
            ->assertSee('sudah tidak bisa dibatalkan');
    }

    public function test_booking_selesai_tidak_bisa_dibatalkan(): void
    {
        $b = $this->buatBooking('GRM-TEST', 'selesai');

        $this->post('/booking/GRM-TEST/batal', ['no_wa' => '6281234567890'])
            ->assertOk()
            ->assertSee('sudah tidak bisa dibatalkan');

        $this->assertSame('selesai', $b->fresh()->status);
    }

    public function test_jam_kembali_tersedia_setelah_dibatalkan(): void
    {
        $this->buatBooking('GRM-AAA1');
        $this->buatBooking('GRM-AAA2');

        $url = '/slot?tanggal=2026-12-10&layanan_id=' . $this->mandi->id;

        $this->assertFalse($this->getJson($url)->json('slot.2.tersedia')); // 10:00 penuh

        $this->post('/booking/GRM-AAA1/batal', ['no_wa' => '6281234567890'])->assertOk();

        $this->assertTrue($this->getJson($url)->json('slot.2.tersedia'));  // 10:00 kosong lagi
    }

    public function test_cek_booking_dibatasi_10_percobaan_per_menit(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/cek-booking', ['kode' => 'GRM-ZZZZ', 'no_wa' => '6281234567890'])
                ->assertStatus(302);
        }

        $this->post('/cek-booking', ['kode' => 'GRM-ZZZZ', 'no_wa' => '6281234567890'])
            ->assertStatus(429);
    }
}
