<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pengaturan;

class BerandaController extends Controller
{
    public function index()
    {
        return view('pelanggan.beranda', [
            'layanan' => Layanan::aktif()->orderBy('durasi_menit')->get(),
            'pengaturan' => Pengaturan::ambil(),
        ]);
    }
}
