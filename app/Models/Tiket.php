<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Tiket extends Model
{
    protected $fillable = [
        'pemesanan_id',
        'kode_tiket',
        'bukti_transfer',
        'status_pembayaran',
        'status_tiket',
        'catatan_admin',
        'tanggal_upload_bukti',
        'tanggal_verifikasi',
        'verified_by'
    ];

    protected $casts = [
        'tanggal_upload_bukti' => 'datetime',
        'tanggal_verifikasi' => 'datetime',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Get bukti transfer URL
    public function getBuktiTransferUrlAttribute()
    {
        if (!$this->bukti_transfer) {
            return null;
        }

        // Check if it's already a full URL
        if (filter_var($this->bukti_transfer, FILTER_VALIDATE_URL)) {
            return $this->bukti_transfer;
        }

        // Check if file exists in storage
        if (Storage::disk('public')->exists($this->bukti_transfer)) {
            return Storage::disk('public')->url($this->bukti_transfer);
        }

        return null;
    }

    // Check if has bukti transfer
    public function hasBuktiTransfer()
    {
        return !empty($this->bukti_transfer) && $this->getBuktiTransferUrlAttribute() !== null;
    }

    // Status helpers - FIXED: Use correct database column names
    public function isPending()
    {
        return $this->status_pembayaran === 'pending';
    }

    public function isVerified()
    {
        return $this->status_pembayaran === 'verified';
    }

    public function isRejected()
    {
        return $this->status_pembayaran === 'rejected';
    }

    public function isActive()
    {
        return $this->status_tiket === 'verified';
    }

    public function isPaid()
    {
        return $this->status_tiket === 'paid';
    }

    public function canUploadProof()
    {
        // FIXED: Based on actual database enum values
        // Allow upload if payment is pending or rejected (not verified)
        // and ticket is not yet verified or rejected
        
        $allowedPaymentStatus = ['pending', 'rejected'];
        $allowedTicketStatus = ['pending_payment', 'paid'];
        
        $canUploadByPayment = in_array($this->status_pembayaran, $allowedPaymentStatus);
        $canUploadByTicket = in_array($this->status_tiket, $allowedTicketStatus);
        
        return $canUploadByPayment && $canUploadByTicket;
    }

    public function canBeVerified()
    {
        return $this->status_pembayaran === 'pending' && $this->hasBuktiTransfer();
    }

    // Get display status for frontend - FIXED: Use correct column names
    public function getDisplayStatusAttribute()
    {
        // Check if verified (both status_pembayaran and status_tiket)
        if ($this->status_pembayaran === 'verified' && $this->status_tiket === 'verified') {
            return 'AKTIF';
        }
        
        // Check if verified (either status)
        if ($this->status_pembayaran === 'verified' || $this->status_tiket === 'verified') {
            return 'AKTIF';
        }
        
        // Check if paid and pending verification
        if ($this->status_tiket === 'paid' && $this->status_pembayaran === 'pending') {
            return 'MENUNGGU VERIFIKASI';
        }
        
        // Check if has bukti transfer and pending
        if ($this->hasBuktiTransfer() && $this->status_pembayaran === 'pending') {
            return 'MENUNGGU VERIFIKASI';
        }
        
        // Check if rejected
        if ($this->status_pembayaran === 'rejected' || $this->status_tiket === 'rejected') {
            return 'DITOLAK';
        }
        
        // Default: belum bayar
        return 'BELUM BAYAR';
    }

    // Get status color for frontend
    public function getStatusColorAttribute()
    {
        switch ($this->display_status) {
            case 'AKTIF':
                return 'success';
            case 'MENUNGGU VERIFIKASI':
                return 'warning';
            case 'DITOLAK':
                return 'danger';
            case 'SUDAH DIGUNAKAN':
                return 'info';
            default:
                return 'secondary';
        }
    }
}