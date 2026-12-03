<?php

namespace App\Http\Controllers;

use App\Models\Layanan;

class BookingController extends Controller
{
    public const RAS = [
        'Domestik',
        'Persia',
        'Anggora',
        'Maine Coon',
        'British Shorthair',
        'Bengal',
        'Ragdoll',
    ];

    public function create()
    {
        return view('pelanggan.booking', [
            'layanan' => Layanan::aktif()->orderBy('durasi_menit')->get(),
            'daftarRas' => self::RAS,
        ]);
    }
}
