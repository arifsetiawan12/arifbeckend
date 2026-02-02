<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TiketController extends Controller
{
    // Get My Tickets
    public function myTickets(Request $request)
    {
        try {
            Log::info('MyTickets API called', ['user_id' => $request->user()?->id]);
            
            $user = $request->user();
            
            if (!$user) {
                Log::warning('MyTickets API: User not authenticated');
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $tikets = Tiket::whereHas('pemesanan', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->with(['pemesanan.event', 'pemesanan.kategoriTiket', 'verifier'])
                ->orderBy('created_at', 'desc')
                ->get();

            Log::info('MyTickets API: Found tickets', ['count' => $tikets->count(), 'user_id' => $user->id]);

            // Transform data to include bukti transfer URL and display status
            $tikets->transform(function ($tiket) {
                $tiket->bukti_transfer_url = $tiket->bukti_transfer_url;
                $tiket->display_status = $tiket->display_status;
                $tiket->status_color = $tiket->status_color;
                return $tiket;
            });

            return response()->json([
                'success' => true,
                'data' => $tikets,
                'count' => $tikets->count()
            ]);
            
        } catch (\Exception $e) {
            Log::error('MyTickets API Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error fetching tickets: ' . $e->getMessage()
            ], 500);
        }
    }

    // Upload Payment Proof
    public function uploadPaymentProof(Request $request, $id)
    {
        try {
            // Log the upload attempt
            Log::info('Upload payment proof attempt', [
                'tiket_id' => $id,
                'user_id' => $request->user()->id,
                'has_file' => $request->hasFile('bukti_transfer'),
                'file_size' => $request->hasFile('bukti_transfer') ? $request->file('bukti_transfer')->getSize() : null
            ]);

            $tiket = Tiket::whereHas('pemesanan', function($query) use ($request) {
                    $query->where('user_id', $request->user()->id);
                })->find($id);

            if (!$tiket) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tiket tidak ditemukan'
                ], 404);
            }

            // Check if ticket can upload proof with detailed debugging
            Log::info('Upload permission check', [
                'tiket_id' => $id,
                'status_pembayaran' => $tiket->status_pembayaran,
                'status_tiket' => $tiket->status_tiket,
                'can_upload' => $tiket->canUploadProof(),
                'allowed_payment_status' => ['pending', 'rejected'],
                'allowed_ticket_status' => ['pending_payment', 'paid']
            ]);

            if (!$tiket->canUploadProof()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat upload bukti transfer untuk tiket ini',
                    'debug' => [
                        'status_pembayaran' => $tiket->status_pembayaran,
                        'status_tiket' => $tiket->status_tiket,
                        'can_upload' => $tiket->canUploadProof(),
                        'reason' => 'Status tiket tidak memungkinkan upload bukti'
                    ]
                ], 400);
            }

            // MINIMAL VALIDATION - Accept any file upload
            Log::info('Upload attempt', [
                'tiket_id' => $id,
                'user_id' => $request->user()->id,
                'has_bukti' => $request->hasFile('bukti'),
                'has_bukti_transfer' => $request->hasFile('bukti_transfer'),
                'all_files' => array_keys($request->allFiles()),
                'all_data' => array_keys($request->all())
            ]);

            // Try to get file from either field name
            $file = null;
            if ($request->hasFile('bukti')) {
                $file = $request->file('bukti');
            } elseif ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
            }

            // Only check if file exists - no other validation
            if (!$file) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak ditemukan',
                    'debug' => [
                        'received_files' => array_keys($request->allFiles()),
                        'has_bukti' => $request->hasFile('bukti'),
                        'has_bukti_transfer' => $request->hasFile('bukti_transfer')
                    ]
                ], 400);
            }
            
            // MINIMAL FILE CHECKS - Accept any file
            Log::info('File received', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'is_valid' => $file->isValid()
            ]);

            // Start database transaction
            \DB::beginTransaction();

            try {
                // Delete old file if exists
                if ($tiket->bukti_transfer && Storage::disk('public')->exists($tiket->bukti_transfer)) {
                    Storage::disk('public')->delete($tiket->bukti_transfer);
                }

                // SIMPLE UPLOAD - Store file directly without UploadService validation
                $fileName = 'bukti_' . time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $file->getClientOriginalExtension();
                $uploadPath = 'uploads/bukti-transfer/' . $fileName;
                
                // Store file directly
                $storedPath = \Illuminate\Support\Facades\Storage::disk('public')->putFileAs(
                    'uploads/bukti-transfer',
                    $file,
                    $fileName
                );

                if (!$storedPath) {
                    throw new \Exception('Failed to store file');
                }

                $uploadResult = [
                    'success' => true,
                    'path' => $storedPath,
                    'url' => \Illuminate\Support\Facades\Storage::disk('public')->url($storedPath),
                    'size' => $file->getSize()
                ];

                // Update tiket - FIXED: Use correct database column names
                $tiket->update([
                    'bukti_transfer' => $storedPath,
                    'status_pembayaran' => 'pending', // Pending admin verification
                    'status_tiket' => 'paid', // User has paid, waiting for verification
                    'tanggal_upload_bukti' => now(),
                    'catatan_admin' => null // Clear previous admin notes
                ]);

                // Also update pemesanan status
                $tiket->pemesanan->update([
                    'status_pembayaran' => 'pending'
                ]);

                \DB::commit();

                Log::info('Upload payment proof successful', [
                    'tiket_id' => $id,
                    'file_path' => $uploadResult['path'],
                    'file_size' => $uploadResult['size']
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Bukti transfer berhasil diupload. Menunggu verifikasi admin.',
                    'data' => [
                        'tiket' => $tiket->fresh(['pemesanan.event', 'pemesanan.kategoriTiket']),
                        'bukti_transfer_url' => $uploadResult['url']
                    ]
                ]);

            } catch (\Exception $e) {
                \DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Upload payment proof error', [
                'tiket_id' => $id,
                'user_id' => $request->user()->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Provide user-friendly error messages based on error type
            $message = 'Gagal upload bukti transfer. ';
            
            if (str_contains($e->getMessage(), 'connection') || str_contains($e->getMessage(), 'network')) {
                $message .= 'Masalah koneksi internet. Pastikan koneksi stabil dan coba lagi.';
            } elseif (str_contains($e->getMessage(), 'storage') || str_contains($e->getMessage(), 'disk')) {
                $message .= 'Masalah penyimpanan server. Silakan coba beberapa saat lagi.';
            } elseif (str_contains($e->getMessage(), 'size') || str_contains($e->getMessage(), 'large')) {
                $message .= 'File terlalu besar. Kompres gambar dan coba lagi.';
            } else {
                $message .= 'Silakan periksa koneksi internet dan coba lagi.';
            }

            return response()->json([
                'success' => false,
                'message' => $message,
                'error_code' => 'UPLOAD_FAILED'
            ], 500);
        }
    }

    // Verify Payment (Admin only)
    public function verifyPayment(Request $request, $id)
    {
        $tiket = Tiket::find($id);

        if (!$tiket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan'
            ], 404);
        }

        if (!$tiket->canBeVerified()) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak dapat diverifikasi'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:verified,rejected',
            'catatan_admin' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $status = $request->status;
        $newStatusTiket = $status === 'verified' ? 'verified' : 'rejected';
        
        $tiket->update([
            'status_pembayaran' => $status,
            'status_tiket' => $newStatusTiket,
            'catatan_admin' => $request->catatan_admin,
            'tanggal_verifikasi' => now(),
            'verified_by' => $request->user()->id
        ]);

        // Also update pemesanan status
        $tiket->pemesanan->update([
            'status_pembayaran' => $status === 'verified' ? 'paid' : 'cancelled'
        ]);

        Log::info('Tiket verified', [
            'tiket_id' => $tiket->id,
            'kode_tiket' => $tiket->kode_tiket,
            'status_pembayaran' => $status,
            'status_tiket' => $newStatusTiket,
            'verified_by' => $request->user()->id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status pembayaran berhasil diupdate',
            'data' => $tiket->fresh(['pemesanan.event', 'pemesanan.kategoriTiket', 'verifier'])
        ]);
    }

    // Use Ticket (for event entry)
    public function useTicket(Request $request, $id)
    {
        $tiket = Tiket::find($id);

        if (!$tiket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan'
            ], 404);
        }

        // Check if ticket is verified
        if ($tiket->status_pembayaran !== 'verified') {
            return response()->json([
                'success' => false,
                'message' => 'Tiket belum diverifikasi'
            ], 400);
        }

        // Check if already used
        if ($tiket->status_tiket === 'used') {
            return response()->json([
                'success' => false,
                'message' => 'Tiket sudah digunakan'
            ], 400);
        }

        // Update tiket status
        $tiket->update([
            'status_tiket' => 'used'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tiket berhasil digunakan',
            'data' => $tiket->load(['pemesanan.event', 'pemesanan.user'])
        ]);
    }

    // Get Ticket Detail
    public function show($id)
    {
        $tiket = Tiket::with(['pemesanan.event', 'pemesanan.kategoriTiket', 'pemesanan.user', 'verifier'])
            ->find($id);

        if (!$tiket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket not found'
            ], 404);
        }

        // Add bukti transfer URL
        $tiket->bukti_transfer_url = $tiket->bukti_transfer_url;

        return response()->json([
            'success' => true,
            'data' => $tiket
        ]);
    }

    // Get Upload Status
    public function getUploadStatus($id)
    {
        try {
            $tiket = Tiket::with(['pemesanan.event', 'pemesanan.kategoriTiket', 'pemesanan.user'])
                ->find($id);

            if (!$tiket) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tiket tidak ditemukan'
                ], 404);
            }

            // Check if user owns this ticket
            $user = request()->user();
            if ($tiket->pemesanan->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak memiliki akses ke tiket ini'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'tiket_id' => $tiket->id,
                    'kode_tiket' => $tiket->kode_tiket,
                    'status_pembayaran' => $tiket->status_pembayaran,
                    'status_tiket' => $tiket->status_tiket,
                    'has_bukti_transfer' => !empty($tiket->bukti_transfer),
                    'bukti_transfer_url' => $tiket->bukti_transfer_url,
                    'tanggal_upload_bukti' => $tiket->tanggal_upload_bukti,
                    'tanggal_verifikasi' => $tiket->tanggal_verifikasi,
                    'catatan_admin' => $tiket->catatan_admin,
                    'can_upload' => $tiket->canUploadProof(),
                    'can_be_verified' => $tiket->canBeVerified(),
                    'display_status' => $tiket->display_status,
                    'status_color' => $tiket->status_color,
                    'event' => [
                        'id' => $tiket->pemesanan->event->id,
                        'nama_event' => $tiket->pemesanan->event->nama_event,
                        'tanggal_event' => $tiket->pemesanan->event->tanggal_event
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Get upload status error', [
                'tiket_id' => $id,
                'user_id' => request()->user()->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error mengambil status upload: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete Payment Proof
    public function deletePaymentProof(Request $request, $id)
    {
        try {
            $tiket = Tiket::whereHas('pemesanan', function($query) use ($request) {
                    $query->where('user_id', $request->user()->id);
                })->find($id);

            if (!$tiket) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tiket tidak ditemukan'
                ], 404);
            }

            // Check if ticket has bukti transfer
            if (!$tiket->bukti_transfer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada bukti transfer untuk dihapus'
                ], 400);
            }

            // Check if ticket can still be modified
            if ($tiket->status_pembayaran === 'verified') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus bukti transfer yang sudah diverifikasi'
                ], 400);
            }

            \DB::beginTransaction();

            try {
                // Delete file from storage
                if (Storage::disk('public')->exists($tiket->bukti_transfer)) {
                    Storage::disk('public')->delete($tiket->bukti_transfer);
                }

                // Update tiket
                $tiket->update([
                    'bukti_transfer' => null,
                    'status_pembayaran' => 'unpaid',
                    'status_tiket' => 'unpaid',
                    'tanggal_upload_bukti' => null,
                    'catatan_admin' => null
                ]);

                // Update pemesanan status
                $tiket->pemesanan->update([
                    'status_pembayaran' => 'unpaid'
                ]);

                \DB::commit();

                Log::info('Payment proof deleted', [
                    'tiket_id' => $id,
                    'user_id' => $request->user()->id
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Bukti transfer berhasil dihapus',
                    'data' => $tiket->fresh(['pemesanan.event', 'pemesanan.kategoriTiket'])
                ]);

            } catch (\Exception $e) {
                \DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Delete payment proof error', [
                'tiket_id' => $id,
                'user_id' => $request->user()->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus bukti transfer: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get Tickets Pending Verification (Admin only)
    public function pendingVerification(Request $request)
    {
        $tikets = Tiket::where('status_pembayaran', 'pending')
            ->whereNotNull('bukti_transfer')
            ->with(['pemesanan.event', 'pemesanan.kategoriTiket', 'pemesanan.user'])
            ->orderBy('tanggal_upload_bukti', 'asc')
            ->paginate(20);

        // Transform data to include bukti transfer URL
        $tikets->getCollection()->transform(function ($tiket) {
            $tiket->bukti_transfer_url = $tiket->bukti_transfer_url;
            return $tiket;
        });

        return response()->json([
            'success' => true,
            'data' => $tikets
        ]);
    }
}