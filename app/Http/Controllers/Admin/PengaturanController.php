<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function edit()
    {
        return view('admin.pengaturan.edit', ['p' => Pengaturan::ambil()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'jam_buka'        => ['required', 'date_format:H:i'],
            'jam_tutup'       => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value <= (string) $request->input('jam_buka')) {
                        $fail('Jam tutup harus setelah jam buka.');
                    }
                },
            ],
            'jumlah_groomer'  => ['required', 'integer', 'min:1', 'max:50'],
            'batas_batal_jam' => ['required', 'integer', 'min:0', 'max:72'],
        ], [
            'jam_buka.required'         => 'Jam buka wajib diisi.',
            'jam_buka.date_format'      => 'Format jam buka tidak valid.',
            'jam_tutup.required'        => 'Jam tutup wajib diisi.',
            'jam_tutup.date_format'     => 'Format jam tutup tidak valid.',
            'jumlah_groomer.required'   => 'Jumlah groomer wajib diisi.',
            'jumlah_groomer.integer'    => 'Jumlah groomer harus berupa angka.',
            'jumlah_groomer.min'        => 'Jumlah groomer minimal 1.',
            'batas_batal_jam.required'  => 'Batas pembatalan wajib diisi.',
            'batas_batal_jam.integer'   => 'Batas pembatalan harus berupa angka.',
            'batas_batal_jam.min'       => 'Batas pembatalan tidak boleh negatif.',
        ]);

        Pengaturan::ambil()->update($data);

        return redirect()->route('admin.pengaturan.edit')->with('sukses', 'Pengaturan berhasil disimpan.');
    }
}
