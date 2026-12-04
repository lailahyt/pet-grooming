<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Services\KodeBooking;
use App\Services\SlotService;
use App\Support\NomorWa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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

    public function store(StoreBookingRequest $request, SlotService $slot)
    {
        $data = $request->validated();

        $layanan = Layanan::aktif()->findOrFail($data['layanan_id']);
        $tanggal = Carbon::createFromFormat('Y-m-d', $data['tanggal'])->startOfDay();
        $jamMulai = $data['jam_mulai'];
        $ras = $data['ras'] === 'Lainnya' ? trim($data['ras_lainnya']) : $data['ras'];

        $booking = DB::transaction(function () use ($data, $layanan, $tanggal, $jamMulai, $ras, $slot) {
            // Kunci satu-satunya baris pengaturan. Semua booking yang masuk bersamaan
            // jadi antre di sini, jadi pengecekan di bawah tidak bisa "balapan".
            Pengaturan::lockForUpdate()->firstOrFail();

            // Cek ulang di dalam transaksi (aturan slot hanya ada di SlotService)
            if (! $slot->tersedia($tanggal, $jamMulai, $layanan)) {
                return null;
            }

            $jamSelesai = Carbon::createFromFormat('H:i', $jamMulai)
                ->addMinutes($layanan->durasi_menit)
                ->format('H:i:s');

            return Booking::create([
                'kode'        => KodeBooking::buat(),
                'nama_kucing' => trim($data['nama_kucing']),
                'owner'       => trim($data['owner']),
                'ras'         => $ras,
                'layanan_id'  => $layanan->id,
                'tanggal'     => $tanggal->toDateString(),
                'jam_mulai'   => $jamMulai . ':00',
                'jam_selesai' => $jamSelesai,
                'no_wa'       => NomorWa::normalisasi($data['no_wa']),
                'instagram'   => $data['instagram'] ?? null,
                'catatan'     => $data['catatan'] ?? null,
                'status'      => 'terkonfirmasi',
            ]);
        });

        if (! $booking) {
            return back()
                ->withInput()
                ->withErrors(['jam_mulai_penuh' => 'Jam ini baru saja terisi, silakan pilih jam lain.']);
        }

        return redirect()->route('booking.sukses', $booking->kode);
    }

    public function sukses(string $kode)
    {
        $booking = Booking::with('layanan')->where('kode', $kode)->firstOrFail();

        $teksWa = "Halo admin, saya sudah booking grooming.\n"
            . "Kode: {$booking->kode}\n"
            . "Nama kucing: {$booking->nama_kucing}\n"
            . "Layanan: {$booking->layanan->nama}\n"
            . 'Tanggal: ' . $booking->tanggal->translatedFormat('l, d F Y') . "\n"
            . 'Jam: ' . substr($booking->jam_mulai, 0, 5);

        return view('pelanggan.sukses', [
            'booking' => $booking,
            'linkWa' => 'https://wa.me/' . config('grooming.admin_wa') . '?text=' . rawurlencode($teksWa),
        ]);
    }
}
