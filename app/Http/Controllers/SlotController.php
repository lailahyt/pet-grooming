<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SlotController extends Controller
{
    public function index(Request $request, SlotService $slotService): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'layanan_id' => [
                'required',
                'integer',
                Rule::exists('layanan', 'id')->where('aktif', true),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $tanggal = Carbon::createFromFormat('Y-m-d', $request->query('tanggal'))->startOfDay();
        $layanan = Layanan::findOrFail($request->query('layanan_id'));

        return response()->json([
            'tanggal' => $tanggal->toDateString(),
            'slot' => $slotService->slotUntuk($tanggal, $layanan),
        ]);
    }
}
