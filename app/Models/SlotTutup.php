<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlotTutup extends Model
{
    protected $table = 'slot_tutup';

    protected $fillable = ['tanggal', 'jam_mulai', 'jam_selesai', 'alasan'];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];
}
