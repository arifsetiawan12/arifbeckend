<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriTiket extends Model
{
    protected $fillable = [
        'event_id',
        'nama_kategori',
        'harga',
        'kuota',
        'benefit'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }
}