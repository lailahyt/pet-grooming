<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SlotTutup;
use Illuminate\Http\Request;

class SlotTutupController extends Controller
{
    public function index()
    {
        return view('admin.slot.index', [
            'daftar' => SlotTutup::where('tanggal', '>=', now()->toDateString())
                ->orderBy('tanggal')->orderBy('jam_mulai')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.slot.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal'     => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    // "H:i" berformat tetap, jadi perbandingan teks sama dengan perbandingan waktu
                    if ($value <= (string) $request->input('jam_mulai')) {
                        $fail('Jam selesai harus setelah jam mulai.');
                    }
                },
            ],
            'alasan'      => ['nullable', 'string', 'max:150'],
        ], [
            'tanggal.required'          => 'Tanggal wajib diisi.',
            'tanggal.date_format'       => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal'    => 'Tanggal tidak boleh sebelum hari ini.',
            'jam_mulai.required'        => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format'     => 'Format jam mulai tidak valid.',
            'jam_selesai.required'      => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format'   => 'Format jam selesai tidak valid.',
        ]);

        SlotTutup::create($data);

        return redirect()->route('admin.slot.index')->with('sukses', 'Slot berhasil ditutup.');
    }

    public function destroy(SlotTutup $slot)
    {
        $slot->delete();

        return redirect()->route('admin.slot.index')->with('sukses', 'Slot dibuka kembali.');
    }
}
