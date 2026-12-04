<?php

namespace Tests\Feature;

use Tests\TestCase;

class HalamanErrorTest extends TestCase
{
    public function test_404_memakai_halaman_sendiri(): void
    {
        $this->get('/alamat-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Kembali ke Beranda');
    }

    public function test_halaman_419_429_dan_500_bisa_dirender(): void
    {
        foreach (
            [
                '419' => 'Sesi sudah berakhir',
                '429' => 'Terlalu banyak percobaan',
                '500' => 'Terjadi kesalahan',
            ] as $kode => $judul
        ) {
            $html = view('errors.' . $kode)->render();

            $this->assertStringContainsString($kode, $html);
            $this->assertStringContainsString($judul, $html);
        }
    }
}
