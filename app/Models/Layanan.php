<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = ['nama', 'harga', 'durasi_menit', 'aktif'];

    protected $casts = [
        'harga' => 'integer',
        'durasi_menit' => 'integer',
        'aktif' => 'boolean',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class, 'layanan_id');
    }
}
