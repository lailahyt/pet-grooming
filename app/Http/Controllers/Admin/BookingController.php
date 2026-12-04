<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $this->tanggal($request->query('tanggal'));
        $q = trim((string) $request->query('q', ''));

        $dasar = Booking::where('tanggal', $tanggal->toDateString());

        $ringkasan = [
            'aktif'   => (clone $dasar)->where('status', '!=', 'dibatalkan')->count(),
            'selesai' => (clone $dasar)->where('status', 'selesai')->count(),
            'batal'   => (clone $dasar)->where('status', 'dibatalkan')->count(),
        ];

        $daftar = (clone $dasar)
            ->with('layanan')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama_kucing', 'like', "%{$q}%")
                        ->orWhere('owner', 'like', "%{$q}%");
                });
            })
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.booking.index', [
            'tanggal' => $tanggal,
            'hariIni' => $tanggal->isSameDay(now()),
            'q' => $q,
            'ringkasan' => $ringkasan,
            'daftar' => $daftar,
        ]);
    }

    public function show(Booking $booking)
    {
        $booking->load('layanan');

        $teksWa = "Halo kak {$booking->owner}, kami dari " . config('grooming.nama_usaha')
            . " terkait booking {$booking->kode} untuk {$booking->nama_kucing} pada "
            . $booking->tanggal->translatedFormat('l, d F Y') . ' pukul '
            . substr($booking->jam_mulai, 0, 5) . '.';

        return view('admin.booking.show', [
            'booking' => $booking,
            'linkWa' => 'https://wa.me/' . $booking->no_wa . '?text=' . rawurlencode($teksWa),
        ]);
    }

    public function selesai(Booking $booking)
    {
        // Update bersyarat: hanya jika masih terkonfirmasi
        $ubah = Booking::where('id', $booking->id)
            ->where('status', 'terkonfirmasi')
            ->update(['status' => 'selesai']);

        return redirect()->route('admin.booking.show', $booking)->with(
            $ubah ? 'sukses' : 'galat',
            $ubah ? 'Booking ditandai selesai.' : 'Hanya booking terkonfirmasi yang bisa ditandai selesai.'
        );
    }

    public function batal(Booking $booking)
    {
        // Admin tidak terkena batas jam pembatalan
        $ubah = Booking::where('id', $booking->id)
            ->where('status', 'terkonfirmasi')
            ->update(['status' => 'dibatalkan']);

        return redirect()->route('admin.booking.show', $booking)->with(
            $ubah ? 'sukses' : 'galat',
            $ubah ? 'Booking dibatalkan. Jamnya sudah bisa dipesan lagi.' : 'Hanya booking terkonfirmasi yang bisa dibatalkan.'
        );
    }

    private function tanggal(?string $nilai): Carbon
    {
        if ($nilai && preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $nilai)->startOfDay();
            } catch (\Throwable) {
                // jatuh ke hari ini
            }
        }

        return now()->startOfDay();
    }
}
