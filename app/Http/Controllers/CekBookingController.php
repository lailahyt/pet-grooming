<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pengaturan;
use App\Support\NomorWa;
use Illuminate\Http\Request;

class CekBookingController extends Controller
{
    public function form(Request $request)
    {
        return view('pelanggan.cek', [
            'booking' => null,
            'kode' => $request->query('kode', ''),
            'noWa' => '',
        ]);
    }

    public function cek(Request $request)
    {
        $data = $this->validasi($request);

        $booking = $this->cari($data['kode'], $data['no_wa']);

        if (! $booking) {
            return redirect()->route('cek.form')
                ->withInput()
                ->withErrors(['umum' => 'Booking tidak ditemukan.']);
        }

        return $this->tampil($booking, $data['kode'], $data['no_wa']);
    }

    public function batal(Request $request, string $kode)
    {
        $request->merge(['kode' => $kode]);
        $data = $this->validasi($request);

        $booking = $this->cari($data['kode'], $data['no_wa']);

        if (! $booking) {
            return redirect()->route('cek.form')
                ->withInput()
                ->withErrors(['umum' => 'Booking tidak ditemukan.']);
        }

        $batas = Pengaturan::ambil()->batas_batal_jam;

        if (! $booking->bisaDibatalkan($batas)) {
            $galat = $booking->status === 'terkonfirmasi'
                ? "Pembatalan hanya bisa dilakukan sampai {$batas} jam sebelum jadwal. Silakan hubungi admin lewat WA."
                : 'Booking ini sudah tidak bisa dibatalkan.';

            return $this->tampil($booking, $data['kode'], $data['no_wa'], null, $galat);
        }

        // Update bersyarat: hanya berhasil jika status masih terkonfirmasi
        Booking::where('id', $booking->id)
            ->where('status', 'terkonfirmasi')
            ->update(['status' => 'dibatalkan']);

        return $this->tampil(
            $booking->fresh('layanan'),
            $data['kode'],
            $data['no_wa'],
            'Booking berhasil dibatalkan. Jamnya sudah bisa dipesan orang lain.'
        );
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kode'  => ['required', 'string', 'max:20'],
            'no_wa' => ['required', 'string', 'max:25'],
        ], [
            'kode.required'  => 'Kode booking wajib diisi.',
            'no_wa.required' => 'No HP/WA wajib diisi.',
        ]);
    }

    private function cari(string $kode, string $noWa): ?Booking
    {
        return Booking::with('layanan')
            ->where('kode', strtoupper(trim($kode)))
            ->where('no_wa', NomorWa::normalisasi($noWa))
            ->first();
    }

    private function tampil(Booking $booking, string $kode, string $noWa, ?string $sukses = null, ?string $galat = null)
    {
        $batas = Pengaturan::ambil()->batas_batal_jam;

        $teksWa = "Halo admin, saya ingin menanyakan booking.\n"
            . "Kode: {$booking->kode}\n"
            . "Nama kucing: {$booking->nama_kucing}\n"
            . 'Tanggal: ' . $booking->tanggal->translatedFormat('l, d F Y') . "\n"
            . 'Jam: ' . substr($booking->jam_mulai, 0, 5);

        return view('pelanggan.cek', [
            'booking' => $booking,
            'kode' => $kode,
            'noWa' => $noWa,
            'batas' => $batas,
            'bisaBatal' => $booking->bisaDibatalkan($batas),
            'sukses' => $sukses,
            'galat' => $galat,
            'linkWa' => 'https://wa.me/' . config('grooming.admin_wa') . '?text=' . rawurlencode($teksWa),
        ]);
    }
}
