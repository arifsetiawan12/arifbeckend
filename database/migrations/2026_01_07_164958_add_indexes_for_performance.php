<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kategori_tikets', function (Blueprint $table) {
            $table->index('event_id');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->index('status');
            $table->index('tanggal_event');
            $table->index(['status', 'tanggal_event']);
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            $table->index('event_id');
            $table->index('kategori_tiket_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategori_tikets', function (Blueprint $table) {
            $table->dropIndex(['event_id']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['tanggal_event']);
            $table->dropIndex(['status', 'tanggal_event']);
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropIndex(['event_id']);
            $table->dropIndex(['kategori_tiket_id']);
        });
    }
};
