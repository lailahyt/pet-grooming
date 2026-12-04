<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'kode',
        'nama_kucing',
        'owner',
        'ras',
        'layanan_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'no_wa',
        'instagram',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function waktuMulai(): Carbon
    {
        return Carbon::parse($this->tanggal->toDateString() . ' ' . $this->jam_mulai);
    }

    /** Masih terkonfirmasi, dan sisa waktu sampai jam mulai >= batas (jam). */
    public function bisaDibatalkan(int $batasJam): bool
    {
        return $this->status === 'terkonfirmasi'
            && ($this->waktuMulai()->timestamp - now()->timestamp) >= $batasJam * 3600;
    }
}
