<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_demo_dari_awal_sampai_akhir(): void
    {
        $this->seed();

        $tanggal = now()->addDays(5)->toDateString(); // seeder hanya mengisi hari +1 sampai +3
        $slotUrl = "/slot?tanggal={$tanggal}&layanan_id=1";

        // 1. Beranda dan form tampil
        $this->get('/')->assertOk()->assertSee('Mandi Biasa');
        $this->get('/booking')->assertOk();

        // 2. Pelanggan booking
        $this->post('/booking', [
            'nama_kucing' => 'Kucing Demo',
            'owner' => 'Owner Demo',
            'ras' => 'Persia',
            'no_wa' => '081234567890',
            'layanan_id' => 1,
            'tanggal' => $tanggal,
            'jam_mulai' => '09:00',
        ])->assertRedirect();

        $kode = \App\Models\Booking::where('nama_kucing', 'Kucing Demo')->firstOrFail()->kode;
        $this->get('/booking/sukses/' . $kode)->assertOk()->assertSee($kode);

        // 3. Admin melihat booking tersebut
        $admin = \App\Models\User::where('email', 'admin@grooming.test')->firstOrFail();
        $this->actingAs($admin)->get("/admin/booking?tanggal={$tanggal}")
            ->assertOk()->assertSee('Kucing Demo')->assertSee('Terkonfirmasi');

        // 4. Pelanggan membatalkan, jam tersedia lagi
        $this->post("/booking/{$kode}/batal", ['no_wa' => '081234567890'])
            ->assertOk()->assertSee('berhasil dibatalkan');

        $this->assertTrue($this->getJson($slotUrl)->json('slot.0.tersedia'));

        // 5. Admin melihat status dibatalkan
        $this->actingAs($admin)->get("/admin/booking?tanggal={$tanggal}")
            ->assertOk()->assertSee('Dibatalkan');
    }
}
