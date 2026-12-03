<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
