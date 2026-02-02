<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tikets', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['scanned_by']);
            
            // Remove QR code related fields
            $table->dropColumn(['qr_code', 'scan_time', 'scanned_by']);
            
            // Add payment proof fields
            $table->string('bukti_transfer')->nullable()->after('kode_tiket');
            $table->enum('status_pembayaran', ['pending', 'verified', 'rejected'])->default('pending')->after('bukti_transfer');
            $table->text('catatan_admin')->nullable()->after('status_pembayaran');
            $table->timestamp('tanggal_upload_bukti')->nullable()->after('catatan_admin');
            $table->timestamp('tanggal_verifikasi')->nullable()->after('tanggal_upload_bukti');
            $table->foreignId('verified_by')->nullable()->constrained('users')->after('tanggal_verifikasi');
            
            // Modify status_tiket enum to match new flow
            $table->dropColumn('status_tiket');
        });
        
        // Add new status_tiket column with updated enum values
        Schema::table('tikets', function (Blueprint $table) {
            $table->enum('status_tiket', ['pending_payment', 'paid', 'verified', 'rejected', 'used', 'cancelled'])->default('pending_payment')->after('status_pembayaran');
        });
    }

    public function down()
    {
        Schema::table('tikets', function (Blueprint $table) {
            // Remove payment proof fields
            $table->dropForeign(['verified_by']);
            $table->dropColumn([
                'bukti_transfer', 
                'status_pembayaran', 
                'catatan_admin', 
                'tanggal_upload_bukti', 
                'tanggal_verifikasi', 
                'verified_by',
                'status_tiket'
            ]);
            
            // Restore QR code fields
            $table->text('qr_code');
            $table->timestamp('scan_time')->nullable();
            $table->foreignId('scanned_by')->nullable()->constrained('users');
            $table->enum('status_tiket', ['active', 'used', 'expired'])->default('active');
        });
    }
};