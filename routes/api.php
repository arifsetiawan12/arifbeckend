<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\KategoriTiketController;
use App\Http\Controllers\API\PemesananController;
use App\Http\Controllers\API\TiketController;
use App\Http\Controllers\API\ReportController;

// Public Routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Test route (public)
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working',
        'timestamp' => now()
    ]);
});

// Test database connection
Route::get('/test-db', function () {
    try {
        $events = \App\Models\Event::count();
        $users = \App\Models\User::count();
        $tikets = \App\Models\Tiket::count();
        
        return response()->json([
            'success' => true,
            'message' => 'Database connection working',
            'data' => [
                'events_count' => $events,
                'users_count' => $users,
                'tikets_count' => $tikets
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ], 500);
    }
});

// Public Event Routes
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show']);
Route::get('/events-upcoming', [EventController::class, 'upcoming']);
Route::get('/events/{id}/kategori', [KategoriTiketController::class, 'getByEvent']);

// Alternative route for kategori-tiket (for backward compatibility)
Route::get('/kategori-tiket/event/{eventId}', [KategoriTiketController::class, 'getByEvent']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Events Management (Organizer/Admin)
    Route::middleware('role:organizer,admin')->group(function () {
        Route::post('/events', [EventController::class, 'store']);
        Route::put('/events/{id}', [EventController::class, 'update']);
        Route::delete('/events/{id}', [EventController::class, 'destroy']);
        
        Route::post('/kategori-tiket', [KategoriTiketController::class, 'store']);
        Route::put('/kategori-tiket/{id}', [KategoriTiketController::class, 'update']);
        Route::delete('/kategori-tiket/{id}', [KategoriTiketController::class, 'destroy']);
    });

    // Pemesanan (create untuk simpan tiket, view untuk melihat data)
    Route::post('/pemesanan', [PemesananController::class, 'store']);
    Route::get('/pemesanan/my', [PemesananController::class, 'myPemesanan']);
    Route::get('/pemesanan/{id}', [PemesananController::class, 'show']);
    Route::post('/pemesanan/{id}/cancel', [PemesananController::class, 'cancel']);

    // Tiket Routes
    Route::prefix('tiket')->group(function () {
        // Get tickets
        Route::get('/my', [TiketController::class, 'myTickets']);
        Route::get('/{id}', [TiketController::class, 'show']);
        
        // Upload bukti transfer (payment proof)
        Route::post('/{id}/upload-bukti', [TiketController::class, 'uploadPaymentProof'])
            ->middleware('upload.errors'); // Apply upload error handling middleware
        
        // Alternative upload routes for different frontend implementations
        Route::post('/{id}/upload-payment-proof', [TiketController::class, 'uploadPaymentProof'])
            ->middleware('upload.errors');
        Route::post('/{id}/bukti-transfer', [TiketController::class, 'uploadPaymentProof'])
            ->middleware('upload.errors');
        
        // Use ticket (for event entry)
        Route::post('/{id}/use', [TiketController::class, 'useTicket']);
        
        // Get upload status
        Route::get('/{id}/upload-status', [TiketController::class, 'getUploadStatus']);
    });
    
    // Alternative tiket routes for backward compatibility
    Route::get('/tikets/my-tickets', [TiketController::class, 'myTickets']); // Alternative route for frontend compatibility
    
    // Debug route to test API
    Route::get('/test-auth', function(Request $request) {
        return response()->json([
            'success' => true,
            'user' => $request->user(),
            'message' => 'Authentication working'
        ]);
    });
    
    // Admin only routes for ticket verification
    Route::middleware('role:admin,organizer')->group(function () {
        Route::get('/tiket/pending-verification', [TiketController::class, 'pendingVerification']);
        Route::post('/tiket/{id}/verify', [TiketController::class, 'verifyPayment']);
    });

    // Reports
    Route::get('/dashboard', [ReportController::class, 'dashboard']);
    Route::get('/report/sales', [ReportController::class, 'salesReport']);
    Route::get('/report/attendance/{eventId}', [ReportController::class, 'attendanceReport']);
    Route::get('/report/event-performance', [ReportController::class, 'eventPerformance']);
});