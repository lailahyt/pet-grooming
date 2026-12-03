<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Models\SlotTutup;
use Carbon\Carbon;

class SlotService
{
    /** Jarak antar pilihan jam (menit). */
    public const INTERVAL_MENIT = 30;

    /**
     * Daftar jam tiap 30 menit dari jam buka sampai sebelum jam tutup.
     * Hasil: [ ['jam' => '09:00', 'tersedia' => true], ... ]
     */
    public function slotUntuk(Carbon $tanggal, Layanan $layanan): array
    {
        $konteks = $this->muat($tanggal);
        $buka = $konteks['buka'];
        $tutup = $konteks['tutup_jam'];

        $hasil = [];
        for ($mulai = $buka; $mulai < $tutup; $mulai += self::INTERVAL_MENIT) {
            $hasil[] = [
                'jam' => $this->keJam($mulai),
                'tersedia' => $this->cek($tanggal, $mulai, $layanan->durasi_menit, $konteks),
            ];
        }

        return $hasil;
    }

    /**
     * Cek satu jam mulai. Dipakai juga saat menyimpan booking (Langkah 4),
     * jadi seluruh aturan slot hanya ada di sini.
     *
     * @param string $jamMulai format "H:i" atau "H:i:s"
     */
    public function tersedia(Carbon $tanggal, string $jamMulai, Layanan $layanan): bool
    {
        return $this->cek(
            $tanggal,
            $this->keMenit($jamMulai),
            $layanan->durasi_menit,
            $this->muat($tanggal)
        );
    }

    /** Ambil semua data yang dibutuhkan untuk satu tanggal (3 query). */
    private function muat(Carbon $tanggal): array
    {
        $pengaturan = Pengaturan::ambil();
        $tgl = $tanggal->toDateString();

        $booking = Booking::where('tanggal', $tgl)
            ->where('status', '!=', 'dibatalkan')
            ->get(['jam_mulai', 'jam_selesai'])
            ->map(fn($b) => [$this->keMenit($b->jam_mulai), $this->keMenit($b->jam_selesai)])
            ->all();

        $tutup = SlotTutup::where('tanggal', $tgl)
            ->get(['jam_mulai', 'jam_selesai'])
            ->map(fn($s) => [$this->keMenit($s->jam_mulai), $this->keMenit($s->jam_selesai)])
            ->all();

        return [
            'buka' => $this->keMenit($pengaturan->jam_buka),
            'tutup_jam' => $this->keMenit($pengaturan->jam_tutup),
            'groomer' => $pengaturan->jumlah_groomer,
            'booking' => $booking,
            'slot_tutup' => $tutup,
        ];
    }

    /** Semua aturan slot (PRD bagian 8). Satuan waktu: menit sejak 00:00. */
    private function cek(Carbon $tanggal, int $mulai, int $durasi, array $k): bool
    {
        $selesai = $mulai + $durasi;

        // Tanggal lampau, atau hari ini tapi jam sudah lewat
        $sekarang = now();
        $hariIni = $sekarang->toDateString();
        if ($tanggal->toDateString() < $hariIni) {
            return false;
        }
        if (
            $tanggal->toDateString() === $hariIni
            && $mulai <= $sekarang->hour * 60 + $sekarang->minute
        ) {
            return false;
        }

        // 0. Harus di dalam jam buka
        if ($mulai < $k['buka']) {
            return false;
        }

        // 1. Jam selesai tidak boleh melewati jam tutup
        if ($selesai > $k['tutup_jam']) {
            return false;
        }

        // 2. Tidak boleh bertumpang tindih dengan slot yang ditutup admin
        foreach ($k['slot_tutup'] as [$tMulai, $tSelesai]) {
            if ($this->tumpangTindih($mulai, $selesai, $tMulai, $tSelesai)) {
                return false;
            }
        }

        // 3. Booking aktif yang tumpang tindih harus kurang dari jumlah groomer
        $bentrok = 0;
        foreach ($k['booking'] as [$bMulai, $bSelesai]) {
            if ($this->tumpangTindih($mulai, $selesai, $bMulai, $bSelesai)) {
                $bentrok++;
            }
        }

        return $bentrok < $k['groomer'];
    }

    private function tumpangTindih(int $mulaiA, int $selesaiA, int $mulaiB, int $selesaiB): bool
    {
        return $mulaiA < $selesaiB && $selesaiA > $mulaiB;
    }

    /** "09:30" atau "09:30:00" menjadi 570. */
    private function keMenit(string $waktu): int
    {
        [$jam, $menit] = array_map('intval', explode(':', $waktu));

        return $jam * 60 + $menit;
    }

    /** 570 menjadi "09:30". */
    private function keJam(int $menit): string
    {
        return sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
    }
}
