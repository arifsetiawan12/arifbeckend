<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TiketController;
use App\Http\Controllers\API\EventController;

/*
|--------------------------------------------------------------------------
| Upload Routes
|--------------------------------------------------------------------------
|
| Dedicated routes for file upload functionality
| All routes require authentication and apply upload error handling
|
*/

Route::middleware(['auth:sanctum', 'upload.errors'])->group(function () {
    
    // Tiket Upload Routes
    Route::prefix('tiket')->group(function () {
        
        // Primary upload route
        Route::post('/{id}/upload-bukti', [TiketController::class, 'uploadPaymentProof'])
            ->name('tiket.upload.bukti');
        
        // Alternative upload routes for different frontend implementations
        Route::post('/{id}/upload-payment-proof', [TiketController::class, 'uploadPaymentProof'])
            ->name('tiket.upload.payment-proof');
            
        Route::post('/{id}/bukti-transfer', [TiketController::class, 'uploadPaymentProof'])
            ->name('tiket.upload.bukti-transfer');
            
        Route::post('/{id}/payment-proof', [TiketController::class, 'uploadPaymentProof'])
            ->name('tiket.upload.proof');
        
        // Upload status check
        Route::get('/{id}/upload-status', [TiketController::class, 'getUploadStatus'])
            ->name('tiket.upload.status');
            
        // Delete uploaded bukti (if needed)
        Route::delete('/{id}/delete-bukti', [TiketController::class, 'deletePaymentProof'])
            ->name('tiket.upload.delete');
    });
    
    // Event Banner Upload Routes (Admin/Organizer only)
    Route::middleware('role:organizer,admin')->group(function () {
        Route::prefix('event')->group(function () {
            
            // Upload event banner
            Route::post('/{id}/upload-banner', [EventController::class, 'uploadBanner'])
                ->name('event.upload.banner');
                
            // Update event banner
            Route::put('/{id}/update-banner', [EventController::class, 'updateBanner'])
                ->name('event.update.banner');
                
            // Delete event banner
            Route::delete('/{id}/delete-banner', [EventController::class, 'deleteBanner'])
                ->name('event.delete.banner');
        });
    });
    
    // General Upload Routes
    Route::prefix('upload')->group(function () {
        
        // Test upload endpoint
        Route::post('/test', function(\Illuminate\Http\Request $request) {
            try {
                if (!$request->hasFile('file')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No file uploaded'
                    ], 400);
                }
                
                $file = $request->file('file');
                $uploadService = new \App\Services\UploadService();
                
                $result = $uploadService->uploadFile(
                    $file,
                    'uploads/test',
                    [
                        'prefix' => 'test',
                        'max_size' => 10240,
                        'allowed_types' => ['jpeg', 'jpg', 'png', 'webp', 'pdf', 'txt']
                    ]
                );
                
                if ($result['success']) {
                    // Clean up test file immediately
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($result['path']);
                }
                
                return response()->json($result);
                
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Upload test failed: ' . $e->getMessage()
                ], 500);
            }
        })->name('upload.test');
        
        // Get upload configuration
        Route::get('/config', function() {
            return response()->json([
                'success' => true,
                'data' => [
                    'max_file_size' => config('upload.max_file_size'),
                    'allowed_image_types' => config('upload.allowed_image_types'),
                    'allowed_document_types' => config('upload.allowed_document_types'),
                    'storage_disk' => config('upload.storage_disk'),
                    'paths' => config('upload.paths')
                ]
            ]);
        })->name('upload.config');
    });
});

// Public upload routes (no authentication required)
Route::prefix('public/upload')->group(function () {
    
    // Get upload limits (for frontend validation)
    Route::get('/limits', function() {
        return response()->json([
            'success' => true,
            'data' => [
                'max_file_size_mb' => config('upload.max_file_size') / 1024,
                'max_file_size_bytes' => config('upload.max_file_size') * 1024,
                'allowed_image_types' => config('upload.allowed_image_types'),
                'php_upload_max_filesize' => ini_get('upload_max_filesize'),
                'php_post_max_size' => ini_get('post_max_size'),
                'php_memory_limit' => ini_get('memory_limit')
            ]
        ]);
    })->name('upload.limits');
});