<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminBookingTest extends TestCase
{
    use RefreshDatabase;

    private Layanan $mandi;
    private User $admin;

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

        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@grooming.test',
            'password' => Hash::make('password'),
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function buatBooking(
        string $kode,
        string $kucing = 'Mochi',
        string $tanggal = '2026-12-03',
        string $jam = '10:00:00',
        string $status = 'terkonfirmasi'
    ): Booking {
        return Booking::create([
            'kode' => $kode,
            'nama_kucing' => $kucing,
            'owner' => 'Rina',
            'ras' => 'Persia',
            'layanan_id' => $this->mandi->id,
            'tanggal' => $tanggal,
            'jam_mulai' => $jam,
            'jam_selesai' => Carbon::parse($jam)->addHour()->format('H:i:s'),
            'no_wa' => '6281234567890',
            'status' => $status,
        ]);
    }

    // ---------- Akses ----------

    public function test_tamu_diarahkan_ke_login_dari_daftar(): void
    {
        $this->get('/admin/booking')->assertRedirect(route('login'));
    }

    public function test_tamu_diarahkan_ke_login_dari_detail(): void
    {
        $b = $this->buatBooking('GRM-AAA1');

        $this->get('/admin/booking/' . $b->id)->assertRedirect(route('login'));
    }

    public function test_tamu_tidak_bisa_mengubah_status(): void
    {
        $b = $this->buatBooking('GRM-AAA1');

        $this->post('/admin/booking/' . $b->id . '/batal')->assertRedirect(route('login'));
        $this->post('/admin/booking/' . $b->id . '/selesai')->assertRedirect(route('login'));

        $this->assertSame('terkonfirmasi', $b->fresh()->status);
    }

    // ---------- Login ----------

    public function test_login_berhasil(): void
    {
        $this->post('/admin/login', ['email' => 'admin@grooming.test', 'password' => 'password'])
            ->assertRedirect(route('admin.booking.index'));

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_login_gagal(): void
    {
        $this->post('/admin/login', ['email' => 'admin@grooming.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_dibatasi_5_percobaan_per_menit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'admin@grooming.test', 'password' => 'salah'])
                ->assertStatus(302);
        }

        $this->post('/admin/login', ['email' => 'admin@grooming.test', 'password' => 'salah'])
            ->assertStatus(429);
    }

    public function test_logout(): void
    {
        $this->actingAs($this->admin)->post('/admin/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    // ---------- Daftar ----------

    public function test_daftar_default_hari_ini(): void
    {
        $this->buatBooking('GRM-AAA1', 'Mochi', '2026-12-03', '10:00:00');
        $this->buatBooking('GRM-AAA2', 'Luna', '2026-12-04', '10:00:00');

        $this->actingAs($this->admin)->get('/admin/booking')
            ->assertOk()
            ->assertSee('Mochi')
            ->assertDontSee('Luna');
    }

    public function test_daftar_menurut_tanggal(): void
    {
        $this->buatBooking('GRM-AAA1', 'Mochi', '2026-12-03');
        $this->buatBooking('GRM-AAA2', 'Luna', '2026-12-04');

        $this->actingAs($this->admin)->get('/admin/booking?tanggal=2026-12-04')
            ->assertOk()
            ->assertSee('Luna')
            ->assertDontSee('Mochi');
    }

    public function test_cari_berdasarkan_nama_kucing(): void
    {
        $this->buatBooking('GRM-AAA1', 'Mochi');
        $this->buatBooking('GRM-AAA2', 'Luna', '2026-12-03', '11:00:00');

        $this->actingAs($this->admin)->get('/admin/booking?q=Luna')
            ->assertOk()
            ->assertSee('Luna')
            ->assertDontSee('Mochi');
    }

    public function test_keadaan_kosong(): void
    {
        $this->actingAs($this->admin)->get('/admin/booking')
            ->assertOk()
            ->assertSee('Belum ada booking pada tanggal ini.');
    }

    // ---------- Detail dan status ----------

    public function test_detail_menampilkan_data_lengkap(): void
    {
        $b = $this->buatBooking('GRM-AAA1');

        $this->actingAs($this->admin)->get('/admin/booking/' . $b->id)
            ->assertOk()
            ->assertSee('GRM-AAA1')
            ->assertSee('Mochi')
            ->assertSee('6281234567890')
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_tandai_selesai(): void
    {
        $b = $this->buatBooking('GRM-AAA1');

        $this->actingAs($this->admin)->post('/admin/booking/' . $b->id . '/selesai')
            ->assertRedirect(route('admin.booking.show', $b));

        $this->assertSame('selesai', $b->fresh()->status);
    }

    public function test_admin_membatalkan_booking(): void
    {
        $b = $this->buatBooking('GRM-AAA1');

        $this->actingAs($this->admin)->post('/admin/booking/' . $b->id . '/batal')
            ->assertRedirect(route('admin.booking.show', $b));

        $this->assertSame('dibatalkan', $b->fresh()->status);
    }

    public function test_admin_bisa_batal_walau_melewati_batas_jam_pelanggan(): void
    {
        $b = $this->buatBooking('GRM-AAA1', 'Mochi', '2026-12-03', '08:30:00'); // 30 menit lagi

        $this->actingAs($this->admin)->post('/admin/booking/' . $b->id . '/batal');

        $this->assertSame('dibatalkan', $b->fresh()->status);
    }

    public function test_booking_selesai_tidak_bisa_dibatalkan_admin(): void
    {
        $b = $this->buatBooking('GRM-AAA1', 'Mochi', '2026-12-03', '10:00:00', 'selesai');

        $this->actingAs($this->admin)->post('/admin/booking/' . $b->id . '/batal')
            ->assertSessionHas('galat');

        $this->assertSame('selesai', $b->fresh()->status);
    }

    public function test_jam_kosong_lagi_setelah_admin_membatalkan(): void
    {
        $a = $this->buatBooking('GRM-AAA1', 'Mochi', '2026-12-10');
        $this->buatBooking('GRM-AAA2', 'Luna', '2026-12-10');

        $url = '/slot?tanggal=2026-12-10&layanan_id=' . $this->mandi->id;
        $this->assertFalse($this->getJson($url)->json('slot.2.tersedia'));

        $this->actingAs($this->admin)->post('/admin/booking/' . $a->id . '/batal');

        $this->assertTrue($this->getJson($url)->json('slot.2.tersedia'));
    }
}
