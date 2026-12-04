<?php

namespace App\Services;

use App\Models\Booking;
use RuntimeException;

class KodeBooking
{
    // Tanpa huruf/angka yang mirip (O, 0, I, 1) agar mudah dibaca dan diketik
    private const KARAKTER = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public static function buat(): string
    {
        for ($i = 0; $i < 20; $i++) {
            $acak = '';
            for ($j = 0; $j < 4; $j++) {
                $acak .= self::KARAKTER[random_int(0, strlen(self::KARAKTER) - 1)];
            }
            $kode = 'GRM-' . $acak;

            if (! Booking::where('kode', $kode)->exists()) {
                return $kode;
            }
        }

        throw new RuntimeException('Gagal membuat kode booking unik.');
    }
}
