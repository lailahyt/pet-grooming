<?php

namespace App\Support;

class NomorWa
{
    /**
     * Ubah "0812-3456-7890", "+62 812 3456 7890", atau "62812..." menjadi "628123456789 0".
     * Hasil selalu berawalan 62 dan hanya berisi angka.
     */
    public static function normalisasi(?string $nomor): string
    {
        $angka = preg_replace('/\D+/', '', (string) $nomor);

        if (str_starts_with($angka, '0')) {
            return '62' . substr($angka, 1);
        }
        if (str_starts_with($angka, '8')) {
            return '62' . $angka;
        }

        return $angka;
    }

    /** Nomor seluler Indonesia: 628 diikuti 8 sampai 12 angka. */
    public static function valid(?string $nomor): bool
    {
        return (bool) preg_match('/^628\d{8,12}$/', self::normalisasi($nomor));
    }
}
