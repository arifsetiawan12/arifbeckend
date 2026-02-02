<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pemesanan extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        'kategori_tiket_id',
        'kode_booking',
        'jumlah_tiket',
        'total_harga',
        'status_pembayaran',
        'metode_pembayaran',
        'tanggal_pesan'
    ];

    protected $casts = [
        'tanggal_pesan' => 'datetime',
        'total_harga' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function kategoriTiket()
    {
        return $this->belongsTo(KategoriTiket::class);
    }

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    // Scopes
    public function scopePaid($query)
    {
        return $query->whereIn('status_pembayaran', ['paid', 'verified']);
    }

    public function scopePending($query)
    {
        return $query->where('status_pembayaran', 'pending');
    }

    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_pesan', [$startDate, $endDate]);
    }
}