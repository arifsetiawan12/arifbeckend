<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    protected $fillable = [
        'nama_event',
        'deskripsi',
        'tanggal_event',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'foto_banner',
        'foto_banner_original_name',
        'kapasitas',
        'harga_tiket',
        'status'
    ];

    protected $casts = [
        'tanggal_event' => 'date',
        'waktu_mulai' => 'datetime:H:i',
        'waktu_selesai' => 'datetime:H:i',
    ];

    public function kategoriTikets()
    {
        return $this->hasMany(KategoriTiket::class);
    }

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }

    /**
     * Get the full URL for the banner image
     */
    public function getBannerUrlAttribute()
    {
        if (!$this->foto_banner) {
            return null;
        }

        // If it's already a full URL, return as is
        if (str_starts_with($this->foto_banner, 'http')) {
            return $this->foto_banner;
        }

        // Generate URL from storage
        return Storage::disk('public')->url($this->foto_banner);
    }

    /**
     * Check if event has a banner image
     */
    public function hasBanner()
    {
        return !empty($this->foto_banner) && Storage::disk('public')->exists($this->foto_banner);
    }
}