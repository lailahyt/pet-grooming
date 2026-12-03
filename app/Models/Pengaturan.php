<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = ['jam_buka', 'jam_tutup', 'jumlah_groomer', 'batas_batal_jam'];

    protected $casts = [
        'jumlah_groomer' => 'integer',
        'batas_batal_jam' => 'integer',
    ];

    /** Hanya ada satu baris pengaturan. */
    public static function ambil(): self
    {
        return static::firstOrFail();
    }
}
