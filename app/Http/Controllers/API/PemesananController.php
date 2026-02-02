<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Tiket;
use App\Models\KategoriTiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PemesananController extends Controller
{
    // Create Pemesanan
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'kategori_tiket_id' => 'required|exists:kategori_tikets,id',
            'jumlah_tiket' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Check kuota
        $kategori = KategoriTiket::find($request->kategori_tiket_id);
        $terjual = Pemesanan::where('kategori_tiket_id', $request->kategori_tiket_id)
            ->where('status_pembayaran', 'paid')
            ->sum('jumlah_tiket');

        if (($terjual + $request->jumlah_tiket) > $kategori->kuota) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota tiket tidak mencukupi'
            ], 400);
        }

        // Create pemesanan
        $pemesanan = Pemesanan::create([
            'user_id' => $request->user()->id,
            'event_id' => $request->event_id,
            'kategori_tiket_id' => $request->kategori_tiket_id,
            'kode_booking' => 'BK' . strtoupper(Str::random(8)),
            'jumlah_tiket' => $request->jumlah_tiket,
            'total_harga' => $kategori->harga * $request->jumlah_tiket,
            'status_pembayaran' => 'pending',
            'tanggal_pesan' => now()
        ]);

        // Generate tiket dengan status pending payment
        for ($i = 0; $i < $pemesanan->jumlah_tiket; $i++) {
            $kode_tiket = 'TIK' . strtoupper(Str::random(10));

            Tiket::create([
                'pemesanan_id' => $pemesanan->id,
                'kode_tiket' => $kode_tiket,
                'status_pembayaran' => 'pending',
                'status_tiket' => 'pending_payment'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pemesanan berhasil dibuat. Silakan upload bukti transfer.',
            'data' => $pemesanan->load(['event', 'kategoriTiket', 'tikets'])
        ], 201);
    }

    // Get My Pemesanan
    public function myPemesanan(Request $request)
    {
        $pemesanan = Pemesanan::where('user_id', $request->user()->id)
            ->with(['event', 'kategoriTiket', 'tikets.verifier'])
            ->latest()
            ->get();

        // Transform data to include bukti transfer URLs
        $pemesanan->transform(function ($order) {
            $order->tikets->transform(function ($tiket) {
                $tiket->bukti_transfer_url = $tiket->bukti_transfer_url;
                return $tiket;
            });
            return $order;
        });

        return response()->json([
            'success' => true,
            'data' => $pemesanan
        ]);
    }

    // Get Pemesanan Detail
    public function show($id)
    {
        $pemesanan = Pemesanan::with(['event', 'kategoriTiket', 'tikets.verifier', 'user'])
            ->find($id);

        if (!$pemesanan) {
            return response()->json([
                'success' => false,
                'message' => 'Pemesanan not found'
            ], 404);
        }

        // Transform data to include bukti transfer URLs
        $pemesanan->tikets->transform(function ($tiket) {
            $tiket->bukti_transfer_url = $tiket->bukti_transfer_url;
            return $tiket;
        });

        return response()->json([
            'success' => true,
            'data' => $pemesanan
        ]);
    }

    // Cancel Pemesanan
    public function cancel($id, Request $request)
    {
        try {
            $pemesanan = Pemesanan::find($id);

            if (!$pemesanan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pemesanan tidak ditemukan'
                ], 404);
            }

            // Check ownership
            if ($pemesanan->user_id !== $request->user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk membatalkan pesanan ini'
                ], 403);
            }

            // Check if already cancelled
            if ($pemesanan->status_pembayaran === 'cancelled') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan sudah dibatalkan sebelumnya'
                ], 400);
            }

            // Check if already paid/verified
            if (in_array($pemesanan->status_pembayaran, ['paid', 'verified'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat membatalkan pesanan yang sudah dibayar atau diverifikasi'
                ], 400);
            }

            // Check if any ticket has been verified
            $hasVerifiedTickets = $pemesanan->tikets()
                ->whereIn('status_pembayaran', ['verified', 'paid'])
                ->exists();
                
            if ($hasVerifiedTickets) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat membatalkan pesanan dengan tiket yang sudah diverifikasi'
                ], 400);
            }

            // Start database transaction
            \DB::beginTransaction();

            try {
                // Update pemesanan status
                $pemesanan->update([
                    'status_pembayaran' => 'cancelled'
                ]);
                
                // Update all tickets status - only update status_tiket since status_pembayaran enum doesn't include 'cancelled'
                $pemesanan->tikets()->update([
                    'status_tiket' => 'cancelled'
                    // Don't update status_pembayaran as it doesn't have 'cancelled' in enum
                ]);

                \DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Pesanan berhasil dibatalkan'
                ]);

            } catch (\Exception $e) {
                \DB::rollback();
                \Log::error('Error updating cancel status: ' . $e->getMessage());
                
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membatalkan pesanan. Silakan coba lagi.'
                ], 500);
            }

        } catch (\Exception $e) {
            \Log::error('Cancel order error: ' . $e->getMessage(), [
                'pemesanan_id' => $id,
                'user_id' => $request->user()->id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server. Silakan coba lagi dalam beberapa saat.'
            ], 500);
        }
    }
}