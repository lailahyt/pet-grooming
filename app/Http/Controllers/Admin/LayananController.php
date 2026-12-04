<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        return view('admin.layanan.index', [
            'daftar' => Layanan::orderByDesc('aktif')->orderBy('durasi_menit')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.layanan.form', ['layanan' => new Layanan(['aktif' => true])]);
    }

    public function store(Request $request)
    {
        Layanan::create($this->validasi($request) + ['aktif' => true]);

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.form', ['layanan' => $layanan]);
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validasi($request));

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan berhasil diubah.');
    }

    public function toggle(Layanan $layanan)
    {
        $layanan->update(['aktif' => ! $layanan->aktif]);

        return redirect()->route('admin.layanan.index')->with(
            'sukses',
            $layanan->aktif
                ? "Layanan {$layanan->nama} diaktifkan."
                : "Layanan {$layanan->nama} dinonaktifkan. Booking lama tetap tersimpan."
        );
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'         => ['required', 'string', 'max:100'],
            'harga'        => ['required', 'integer', 'min:1', 'max:100000000'],
            'durasi_menit' => ['required', 'integer', 'min:30', 'max:480', 'multiple_of:30'],
        ], [
            'nama.required'         => 'Nama layanan wajib diisi.',
            'harga.required'        => 'Harga wajib diisi.',
            'harga.integer'         => 'Harga harus berupa angka bulat.',
            'harga.min'             => 'Harga harus lebih dari 0.',
            'durasi_menit.required' => 'Durasi wajib diisi.',
            'durasi_menit.integer'  => 'Durasi harus berupa angka.',
            'durasi_menit.min'      => 'Durasi minimal 30 menit.',
            'durasi_menit.max'      => 'Durasi maksimal 480 menit.',
            'durasi_menit.multiple_of' => 'Durasi harus kelipatan 30 menit (30, 60, 90, ...).',
        ]);
    }
}
