<?php

namespace App\Http\Requests;

use App\Http\Controllers\BookingController;
use App\Support\NomorWa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kucing' => ['required', 'string', 'max:100'],
            'owner'       => ['required', 'string', 'max:100'],
            'ras'         => ['required', Rule::in([...BookingController::RAS, 'Lainnya'])],
            'ras_lainnya' => ['nullable', 'required_if:ras,Lainnya', 'string', 'max:50'],
            'no_wa'       => [
                'required',
                'string',
                'max:25',
                function ($attribute, $value, $fail) {
                    if (! NomorWa::valid($value)) {
                        $fail('Nomor HP/WA tidak valid. Contoh: 08123456789.');
                    }
                },
            ],
            'instagram'   => ['nullable', 'string', 'max:50'],
            'catatan'     => ['nullable', 'string', 'max:500'],
            'layanan_id'  => ['required', 'integer', Rule::exists('layanan', 'id')->where('aktif', true)],
            'tanggal'     => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            // Harus kelipatan 30 menit, sama seperti pilihan di SlotService
            'jam_mulai'   => ['required', 'regex:/^([01]\d|2[0-3]):(00|30)$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'              => ':attribute wajib diisi.',
            'required_if'           => ':attribute wajib diisi.',
            'max.string'            => ':attribute terlalu panjang (maksimal :max karakter).',
            'in'                    => 'Pilihan :attribute tidak valid.',
            'exists'                => 'Layanan yang dipilih tidak tersedia.',
            'date_format'           => 'Format :attribute tidak valid.',
            'after_or_equal'        => 'Tanggal tidak boleh sebelum hari ini.',
            'jam_mulai.regex'       => 'Jam yang dipilih tidak valid.',
            'jam_mulai.required'    => 'Pilih jam terlebih dahulu.',
            'layanan_id.required'   => 'Pilih layanan terlebih dahulu.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_kucing' => 'Nama kucing',
            'owner'       => 'Owner',
            'ras'         => 'Jenis ras',
            'ras_lainnya' => 'Jenis ras',
            'no_wa'       => 'No HP/WA',
            'instagram'   => 'Instagram',
            'catatan'     => 'Catatan',
            'tanggal'     => 'Tanggal',
            'jam_mulai'   => 'Jam',
        ];
    }
}
