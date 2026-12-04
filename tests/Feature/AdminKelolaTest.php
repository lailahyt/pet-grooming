<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Models\SlotTutup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminKelolaTest extends TestCase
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

    private function slotUrl(): string
    {
        return '/slot?tanggal=2026-12-10&layanan_id=' . $this->mandi->id;
    }

    // ---------- Akses ----------

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/layanan')->assertRedirect(route('login'));
        $this->get('/admin/slot-tutup')->assertRedirect(route('login'));
        $this->get('/admin/pengaturan')->assertRedirect(route('login'));
        $this->put('/admin/pengaturan', [])->assertRedirect(route('login'));
    }

    // ---------- Layanan ----------

    public function test_halaman_layanan_tampil(): void
    {
        $this->actingAs($this->admin)->get('/admin/layanan')
            ->assertOk()->assertSee('Mandi Biasa');
    }

    public function test_tambah_layanan(): void
    {
        $this->actingAs($this->admin)->post('/admin/layanan', [
            'nama' => 'Potong Kuku',
            'harga' => 25000,
            'durasi_menit' => 30,
        ])->assertRedirect(route('admin.layanan.index'));

        $l = Layanan::where('nama', 'Potong Kuku')->firstOrFail();
        $this->assertTrue($l->aktif);
        $this->assertSame(25000, $l->harga);
    }

    public function test_ubah_layanan(): void
    {
        $this->actingAs($this->admin)->put('/admin/layanan/' . $this->mandi->id, [
            'nama' => 'Mandi Spesial',
            'harga' => 60000,
            'durasi_menit' => 90,
        ])->assertRedirect(route('admin.layanan.index'));

        $this->assertSame('Mandi Spesial', $this->mandi->fresh()->nama);
        $this->assertSame(90, $this->mandi->fresh()->durasi_menit);
    }

    public function test_validasi_layanan(): void
    {
        $a = $this->actingAs($this->admin);

        $a->post('/admin/layanan', [])->assertSessionHasErrors(['nama', 'harga', 'durasi_menit']);
        $a->post('/admin/layanan', ['nama' => 'X', 'harga' => 0, 'durasi_menit' => 60])
            ->assertSessionHasErrors('harga');
        $a->post('/admin/layanan', ['nama' => 'X', 'harga' => 1000, 'durasi_menit' => 45])
            ->assertSessionHasErrors('durasi_menit');
        $a->post('/admin/layanan', ['nama' => 'X', 'harga' => 1000, 'durasi_menit' => -30])
            ->assertSessionHasErrors('durasi_menit');

        $this->assertSame(1, Layanan::count());
    }

    public function test_nonaktifkan_layanan_tidak_menghapus_booking(): void
    {
        Booking::create([
            'kode' => 'GRM-AAA1',
            'nama_kucing' => 'Mochi',
            'owner' => 'Rina',
            'ras' => 'Persia',
            'layanan_id' => $this->mandi->id,
            'tanggal' => '2026-12-10',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'no_wa' => '6281234567890',
            'status' => 'terkonfirmasi',
        ]);

        $this->actingAs($this->admin)->post('/admin/layanan/' . $this->mandi->id . '/aktif')
            ->assertRedirect(route('admin.layanan.index'));

        $this->assertFalse($this->mandi->fresh()->aktif);
        $this->assertSame(1, Booking::count());
    }

    public function test_layanan_nonaktif_hilang_dari_beranda_form_dan_slot(): void
    {
        $this->actingAs($this->admin)
            ->followingRedirects()
            ->post('/admin/layanan/' . $this->mandi->id . '/aktif')
            ->assertOk();

        $this->get('/')->assertOk()->assertDontSee('Mandi Biasa');
        $this->get('/booking')->assertOk()->assertDontSee('Mandi Biasa');
        $this->getJson($this->slotUrl())->assertStatus(422)->assertJsonValidationErrors('layanan_id');
    }

    public function test_layanan_bisa_diaktifkan_lagi(): void
    {
        $this->mandi->update(['aktif' => false]);

        $this->actingAs($this->admin)->post('/admin/layanan/' . $this->mandi->id . '/aktif');

        $this->assertTrue($this->mandi->fresh()->aktif);
        $this->get('/')->assertSee('Mandi Biasa');
    }

    // ---------- Tutup slot ----------

    public function test_tambah_slot_tutup_memengaruhi_slot(): void
    {
        $this->assertTrue($this->getJson($this->slotUrl())->json('slot.6.tersedia')); // 12:00

        $this->actingAs($this->admin)->post('/admin/slot-tutup', [
            'tanggal' => '2026-12-10',
            'jam_mulai' => '12:00',
            'jam_selesai' => '14:00',
            'alasan' => 'Istirahat',
        ])->assertRedirect(route('admin.slot.index'));

        $slot = $this->getJson($this->slotUrl())->json('slot');
        $this->assertSame('12:00', $slot[6]['jam']);
        $this->assertFalse($slot[6]['tersedia']);  // 12:00
        $this->assertFalse($slot[7]['tersedia']);  // 12:30
        $this->assertFalse($slot[9]['tersedia']);  // 13:30
        $this->assertTrue($slot[10]['tersedia']);  // 14:00
    }

    public function test_hapus_slot_tutup_membuka_kembali(): void
    {
        $s = SlotTutup::create(['tanggal' => '2026-12-10', 'jam_mulai' => '12:00', 'jam_selesai' => '14:00']);

        $this->assertFalse($this->getJson($this->slotUrl())->json('slot.6.tersedia'));

        $this->actingAs($this->admin)->delete('/admin/slot-tutup/' . $s->id)
            ->assertRedirect(route('admin.slot.index'));

        $this->assertTrue($this->getJson($this->slotUrl())->json('slot.6.tersedia'));
    }

    public function test_slot_tutup_jam_selesai_harus_setelah_mulai(): void
    {
        $this->actingAs($this->admin)->post('/admin/slot-tutup', [
            'tanggal' => '2026-12-10',
            'jam_mulai' => '14:00',
            'jam_selesai' => '12:00',
        ])->assertSessionHasErrors('jam_selesai');

        $this->actingAs($this->admin)->post('/admin/slot-tutup', [
            'tanggal' => '2026-12-10',
            'jam_mulai' => '14:00',
            'jam_selesai' => '14:00',
        ])->assertSessionHasErrors('jam_selesai');

        $this->assertSame(0, SlotTutup::count());
    }

    public function test_slot_tutup_tanggal_lampau_ditolak(): void
    {
        $this->actingAs($this->admin)->post('/admin/slot-tutup', [
            'tanggal' => '2026-12-02',
            'jam_mulai' => '10:00',
            'jam_selesai' => '12:00',
        ])->assertSessionHasErrors('tanggal');
    }

    public function test_daftar_slot_tutup_hanya_yang_akan_datang(): void
    {
        SlotTutup::create(['tanggal' => '2026-12-01', 'jam_mulai' => '09:00', 'jam_selesai' => '10:00', 'alasan' => 'Sudah lewat']);
        SlotTutup::create(['tanggal' => '2026-12-10', 'jam_mulai' => '09:00', 'jam_selesai' => '10:00', 'alasan' => 'Akan datang']);

        $this->actingAs($this->admin)->get('/admin/slot-tutup')
            ->assertOk()
            ->assertSee('Akan datang')
            ->assertDontSee('Sudah lewat');
    }

    // ---------- Pengaturan ----------

    public function test_halaman_pengaturan_menampilkan_nilai_saat_ini(): void
    {
        $this->actingAs($this->admin)->get('/admin/pengaturan')
            ->assertOk()
            ->assertSee('value="09:00"', false)
            ->assertSee('value="17:00"', false);
    }

    public function test_ubah_pengaturan(): void
    {
        $this->actingAs($this->admin)->put('/admin/pengaturan', [
            'jam_buka' => '08:00',
            'jam_tutup' => '18:00',
            'jumlah_groomer' => 3,
            'batas_batal_jam' => 2,
        ])->assertRedirect(route('admin.pengaturan.edit'));

        $p = Pengaturan::ambil();
        $this->assertSame('08:00', substr($p->jam_buka, 0, 5));
        $this->assertSame('18:00', substr($p->jam_tutup, 0, 5));
        $this->assertSame(3, $p->jumlah_groomer);
        $this->assertSame(2, $p->batas_batal_jam);
    }

    public function test_jam_tutup_harus_setelah_jam_buka(): void
    {
        $this->actingAs($this->admin)->put('/admin/pengaturan', [
            'jam_buka' => '17:00',
            'jam_tutup' => '09:00',
            'jumlah_groomer' => 2,
            'batas_batal_jam' => 3,
        ])->assertSessionHasErrors('jam_tutup');

        $this->assertSame('17:00', substr(Pengaturan::ambil()->jam_tutup, 0, 5));
    }

    public function test_jumlah_groomer_minimal_1(): void
    {
        $this->actingAs($this->admin)->put('/admin/pengaturan', [
            'jam_buka' => '09:00',
            'jam_tutup' => '17:00',
            'jumlah_groomer' => 0,
            'batas_batal_jam' => 3,
        ])->assertSessionHasErrors('jumlah_groomer');
    }

    public function test_ubah_jumlah_groomer_memengaruhi_slot(): void
    {
        Booking::create([
            'kode' => 'GRM-AAA1',
            'nama_kucing' => 'Mochi',
            'owner' => 'Rina',
            'ras' => 'Persia',
            'layanan_id' => $this->mandi->id,
            'tanggal' => '2026-12-10',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'no_wa' => '6281234567890',
            'status' => 'terkonfirmasi',
        ]);

        $this->assertTrue($this->getJson($this->slotUrl())->json('slot.2.tersedia'));  // 2 groomer, 1 terpakai

        $this->actingAs($this->admin)->put('/admin/pengaturan', [
            'jam_buka' => '09:00',
            'jam_tutup' => '17:00',
            'jumlah_groomer' => 1,
            'batas_batal_jam' => 3,
        ]);

        $this->assertFalse($this->getJson($this->slotUrl())->json('slot.2.tersedia')); // 1 groomer, sudah terpakai
    }

    public function test_ubah_jam_tutup_memengaruhi_daftar_slot(): void
    {
        $this->actingAs($this->admin)->put('/admin/pengaturan', [
            'jam_buka' => '09:00',
            'jam_tutup' => '12:00',
            'jumlah_groomer' => 2,
            'batas_batal_jam' => 3,
        ]);

        $slot = $this->getJson($this->slotUrl())->json('slot');

        $this->assertCount(6, $slot); // 09:00 sampai 11:30
        $this->assertSame('11:30', $slot[5]['jam']);
        $this->assertFalse($slot[5]['tersedia']); // 60 menit, selesai 12:30 melewati tutup
        $this->assertTrue($slot[4]['tersedia']);  // 11:00 selesai pas 12:00
    }
}
