<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Services\KodeBooking;
use App\Support\NomorWa;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingStoreTest extends TestCase
{
    use RefreshDatabase;

    private Layanan $mandi; // 60 menit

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

    private function data(array $override = []): array
    {
        return array_merge([
            'nama_kucing' => 'Mochi',
            'owner' => 'Rina',
            'ras' => 'Persia',
            'no_wa' => '0812-3456-7890',
            'instagram' => '@rina',
            'catatan' => 'Agak galak',
            'layanan_id' => $this->mandi->id,
            'tanggal' => '2026-12-10',
            'jam_mulai' => '10:00',
        ], $override);
    }

    private function isiBooking(string $kode, string $mulai = '10:00:00', string $selesai = '11:00:00'): Booking
    {
        return Booking::create([
            'kode' => $kode,
            'nama_kucing' => 'X',
            'owner' => 'Y',
            'ras' => 'Domestik',
            'layanan_id' => $this->mandi->id,
            'tanggal' => '2026-12-10',
            'jam_mulai' => $mulai,
            'jam_selesai' => $selesai,
            'no_wa' => '6281200000000',
            'status' => 'terkonfirmasi',
        ]);
    }

    public function test_booking_berhasil_tersimpan(): void
    {
        $response = $this->post('/booking', $this->data());

        $booking = Booking::firstOrFail();
        $response->assertRedirect('/booking/sukses/' . $booking->kode);

        $this->assertSame('Mochi', $booking->nama_kucing);
        $this->assertSame('terkonfirmasi', $booking->status);
        $this->assertSame('6281234567890', $booking->no_wa);
        $this->assertSame('2026-12-10', $booking->tanggal->toDateString());
        $this->assertSame('10:00:00', $booking->jam_mulai);
        $this->assertSame('11:00:00', $booking->jam_selesai);
        $this->assertMatchesRegularExpression('/^GRM-[A-Z0-9]{4}$/', $booking->kode);
    }

    public function test_halaman_sukses_menampilkan_data(): void
    {
        $this->post('/booking', $this->data());
        $booking = Booking::firstOrFail();

        $this->get('/booking/sukses/' . $booking->kode)
            ->assertOk()
            ->assertSee($booking->kode)
            ->assertSee('Mochi')
            ->assertSee('Mandi Biasa')
            ->assertSee('10:00');
    }

    public function test_kode_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/booking/sukses/GRM-ZZZZ')->assertNotFound();
    }

    public function test_jam_langsung_penuh_setelah_dua_booking(): void
    {
        $this->post('/booking', $this->data());
        $this->post('/booking', $this->data(['nama_kucing' => 'Luna']));

        $slot = $this->getJson('/slot?tanggal=2026-12-10&layanan_id=' . $this->mandi->id)
            ->assertOk()
            ->json('slot.2');

        $this->assertSame('10:00', $slot['jam']);
        $this->assertFalse($slot['tersedia']);
    }

    public function test_booking_di_jam_penuh_ditolak(): void
    {
        $this->isiBooking('GRM-AAA1');
        $this->isiBooking('GRM-AAA2');

        $this->from('/booking')
            ->post('/booking', $this->data())
            ->assertRedirect('/booking')
            ->assertSessionHasErrors('jam_mulai_penuh');

        $this->assertSame(2, Booking::count());
    }

    public function test_input_lama_dipertahankan_saat_ditolak(): void
    {
        $this->isiBooking('GRM-AAA1');
        $this->isiBooking('GRM-AAA2');

        $this->from('/booking')->post('/booking', $this->data());

        $this->assertSame('Mochi', session()->getOldInput('nama_kucing'));
    }

    public function test_kode_booking_selalu_unik(): void
    {
        $kode = [];
        for ($i = 0; $i < 60; $i++) {
            $k = KodeBooking::buat();
            $this->isiBooking($k, '09:00:00', '10:00:00');
            $kode[] = $k;
        }

        $this->assertCount(60, array_unique($kode));
    }

    public function test_ras_lainnya_memakai_teks_yang_diketik(): void
    {
        $this->post('/booking', $this->data(['ras' => 'Lainnya', 'ras_lainnya' => 'Sphynx']));

        $this->assertSame('Sphynx', Booking::firstOrFail()->ras);
    }

    public function test_ras_lainnya_wajib_diisi(): void
    {
        $this->post('/booking', $this->data(['ras' => 'Lainnya', 'ras_lainnya' => '']))
            ->assertSessionHasErrors('ras_lainnya');
    }

    public function test_validasi_isian_wajib(): void
    {
        $this->post('/booking', [])
            ->assertSessionHasErrors(['nama_kucing', 'owner', 'ras', 'no_wa', 'layanan_id', 'tanggal', 'jam_mulai']);

        $this->assertSame(0, Booking::count());
    }

    public function test_tanggal_lampau_ditolak(): void
    {
        $this->post('/booking', $this->data(['tanggal' => '2026-12-02']))
            ->assertSessionHasErrors('tanggal');
    }

    public function test_layanan_nonaktif_ditolak(): void
    {
        $this->mandi->update(['aktif' => false]);

        $this->post('/booking', $this->data())->assertSessionHasErrors('layanan_id');
    }

    public function test_no_wa_tidak_valid_ditolak(): void
    {
        $this->post('/booking', $this->data(['no_wa' => 'abc123']))->assertSessionHasErrors('no_wa');
        $this->post('/booking', $this->data(['no_wa' => '12345']))->assertSessionHasErrors('no_wa');
    }

    public function test_jam_bukan_kelipatan_30_menit_ditolak(): void
    {
        $this->post('/booking', $this->data(['jam_mulai' => '10:15']))->assertSessionHasErrors('jam_mulai');
    }

    public function test_jam_melewati_jam_tutup_ditolak(): void
    {
        $this->from('/booking')
            ->post('/booking', $this->data(['jam_mulai' => '16:30']))
            ->assertSessionHasErrors('jam_mulai_penuh');

        $this->assertSame(0, Booking::count());
    }

    public function test_normalisasi_nomor_wa(): void
    {
        $this->assertSame('6281234567890', NomorWa::normalisasi('0812-3456-7890'));
        $this->assertSame('6281234567890', NomorWa::normalisasi('+62 812 3456 7890'));
        $this->assertSame('6281234567890', NomorWa::normalisasi('6281234567890'));
        $this->assertSame('6281234567890', NomorWa::normalisasi('81234567890'));
    }
}
