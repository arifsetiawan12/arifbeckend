<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\ReportController;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

// Landing page untuk public (sebelum login)
Route::get('/', function () {
    // Jika sudah login, redirect sesuai role
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect('/admin');
        } elseif (Auth::user()->role === 'customer') {
            return redirect()->route('customer.dashboard');
        }
    }

    return view('landing');
});

// Test upload route
Route::get('/test-upload', function () {
    return view('test-upload');
});

Route::post('/test-upload', function (Request $request) {
    $request->validate([
        'image' => 'required|image|mimes:jpeg,jpg,png|max:10240'
    ]);
    
    $file = $request->file('image');
    $filename = time() . '_' . $file->getClientOriginalName();
    $path = $file->storeAs('uploads/events', $filename, 'public');
    
    return back()->with('success', 'Upload berhasil! File: ' . $path);
});

// Program Creator page
Route::get('/creator', function () {
    return view('creator');
})->name('creator');


// Register routes
Route::get('/register', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect('/admin');
        } elseif (Auth::user()->role === 'customer') {
            return redirect()->route('customer.dashboard');
        }
    }
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'no_telepon' => 'nullable|string|max:20'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'no_telepon' => $request->no_telepon,
        'role' => 'customer',
        'status' => 'active'
    ]);

    return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');
})->name('register.store');

// Login routes
Route::get('/login', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect('/admin');
        } elseif (Auth::user()->role === 'customer') {
            return redirect()->route('customer.dashboard');
        }
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    // Cek status user
    if ($user->status !== 'active') {
        return back()->withErrors(['email' => 'Akun Anda tidak aktif.'])->withInput();
    }

    Auth::login($user);

    $request->session()->regenerate();

    // Redirect berdasarkan role
    if ($user->role === 'admin') {
        return redirect('/admin');
    } else {
        return redirect()->route('customer.dashboard');
    }
});

// Logout route
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Public event list (existing API handler)
Route::get('/events', [EventController::class, 'index']);

// Customer dashboard: only customers may access, shows list event
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard-customer', function () {
        $events = Event::with('kategoriTikets')
            ->where('status', 'open')
            ->orderBy('tanggal_event', 'asc')
            ->get();

        return view('customer.dashboard', compact('events'));
    })->name('customer.dashboard');

    // Event detail page
    Route::get('/event/{id}', function ($id) {
        $event = Event::with('kategoriTikets')->findOrFail($id);
        return view('customer.event-detail', compact('event'));
    })->name('event.detail');

    // Test route for debugging tickets
    Route::get('/test-my-tickets', function () {
        $user = Auth::user();
        $tikets = \App\Models\Tiket::whereHas('pemesanan', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['pemesanan.event', 'pemesanan.kategoriTiket'])
            ->get();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ],
            'tickets_count' => $tikets->count(),
            'tickets' => $tikets->map(function($tiket) {
                return [
                    'kode_tiket' => $tiket->kode_tiket,
                    'event_name' => $tiket->pemesanan->event->nama_event,
                    'status_pembayaran' => $tiket->status_pembayaran,
                    'status_tiket' => $tiket->status_tiket,
                    'display_status' => $tiket->display_status,
                    'status_color' => $tiket->status_color
                ];
            })
        ]);
    });

    // My Tickets page
    Route::get('/my-tickets', function () {
        $currentUser = Auth::user();
        
        // Debug: log current user
        \Log::info('My-tickets accessed', [
            'user_id' => $currentUser->id,
            'user_name' => $currentUser->name,
            'user_email' => $currentUser->email
        ]);
        
        $tikets = \App\Models\Tiket::whereHas('pemesanan', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['pemesanan.event', 'pemesanan.kategoriTiket', 'verifier'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Debug: log found tickets
        \Log::info('Tickets found', [
            'user_id' => Auth::id(),
            'tickets_count' => $tikets->count(),
            'tickets' => $tikets->pluck('kode_tiket')->toArray()
        ]);

        return view('customer.my-tickets', compact('tikets'));
    })->name('customer.my-tickets');

    // Ticket View page
    Route::get('/ticket/{kode_tiket}', function ($kode_tiket) {
        $ticket = \App\Models\Tiket::where('kode_tiket', $kode_tiket)
            ->whereHas('pemesanan', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['pemesanan.event', 'pemesanan.kategoriTiket', 'verifier'])
            ->firstOrFail();
        
        return view('customer.ticket-view', compact('ticket'));
    })->name('customer.ticket-view');

    // Payment page
    Route::get('/payment', function () {
        return view('customer.payment');
    })->name('customer.payment');

    // Process payment
    Route::post('/payment/process', function (Request $request) {
        // Add debugging
        \Log::info('Payment process started', [
            'has_file' => $request->hasFile('bukti_transfer'),
            'all_data' => $request->except(['bukti_transfer']),
            'user_id' => Auth::id(),
            'csrf_token' => $request->input('_token')
        ]);

        try {
            $request->validate([
                'event_id' => 'required|exists:events,id',
                'kategori_id' => 'required|exists:kategori_tikets,id',
                'jumlah_tiket' => 'required|integer|min:1',
                'payment_method' => 'required|string',
                'bukti_transfer' => 'required|image|mimes:jpeg,jpg,png|max:5120' // 5MB max
            ]);

            // Get event and category
            $event = \App\Models\Event::findOrFail($request->event_id);
            $kategori = \App\Models\KategoriTiket::findOrFail($request->kategori_id);
            
            // Calculate total
            $harga_per_tiket = $kategori->harga;
            $jumlah_tiket = $request->jumlah_tiket;
            $biaya_admin = 2500;
            $total_harga = ($harga_per_tiket * $jumlah_tiket) + $biaya_admin;

            // Upload bukti transfer
            $bukti_transfer = null;
            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $filename = 'bukti_' . time() . '_' . $file->getClientOriginalName();
                $bukti_transfer = $file->storeAs('uploads/bukti-transfer', $filename, 'public');
                
                \Log::info('File uploaded successfully', [
                    'filename' => $filename,
                    'path' => $bukti_transfer,
                    'size' => $file->getSize()
                ]);
            }

            // Create pemesanan
            $pemesanan = \App\Models\Pemesanan::create([
                'kode_booking' => 'TKT' . strtoupper(uniqid()),
                'user_id' => Auth::id(),
                'event_id' => $request->event_id,
                'kategori_tiket_id' => $request->kategori_id,
                'jumlah_tiket' => $jumlah_tiket,
                'total_harga' => $total_harga,
                'status_pembayaran' => 'pending', // Set as pending, will be updated after admin verification
                'metode_pembayaran' => $request->payment_method,
                'tanggal_pesan' => now()
            ]);

            // Create tiket with payment proof
            $tiket = \App\Models\Tiket::create([
                'kode_tiket' => 'TKT' . strtoupper(uniqid()),
                'pemesanan_id' => $pemesanan->id,
                'status_pembayaran' => 'pending', // Pending admin verification
                'status_tiket' => 'paid', // User has paid, waiting for verification
                'bukti_transfer' => $bukti_transfer,
                'tanggal_upload_bukti' => now()
            ]);

            \Log::info('Payment processed successfully', [
                'pemesanan_id' => $pemesanan->id,
                'tiket_id' => $tiket->id,
                'kode_booking' => $pemesanan->kode_booking
            ]);

            // Return JSON response for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pembayaran berhasil diproses!',
                    'data' => [
                        'kode_booking' => $pemesanan->kode_booking,
                        'redirect_url' => route('customer.my-tickets')
                    ]
                ]);
            }

            return redirect()->route('customer.my-tickets')->with('success', 
                'Pembayaran berhasil diproses! Tiket Anda sedang dalam proses verifikasi admin. Kode booking: ' . $pemesanan->kode_booking);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', [
                'errors' => $e->errors(),
                'input' => $request->except(['bukti_transfer'])
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Payment processing error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    })->name('customer.payment.process');
});

Route::post('/test-livewire-upload', function(Request $request) {
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('uploads/events', $filename, 'public');
        return response()->json(['success' => true, 'path' => $path]);
    }
    return response()->json(['success' => false, 'error' => 'No file uploaded']);
});

// Test upload endpoint for debugging
Route::post('/test-upload-simple', function(Request $request) {
    try {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpeg,jpg,png|max:5120'
        ]);
        
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = 'test_' . time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/bukti-transfer', $filename, 'public');
            
            return response()->json([
                'success' => true,
                'message' => 'Upload berhasil!',
                'path' => $path,
                'url' => Storage::disk('public')->url($path)
            ]);
        }
        
        return response()->json(['success' => false, 'message' => 'No file uploaded']);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
})->name('test.upload.simple');


// Test upload endpoint
Route::post('/admin/test-upload', function(Request $request) {
    try {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/events', $filename, 'public');
            
            return response()->json([
                'success' => true, 
                'message' => 'Upload successful',
                'path' => $path,
                'url' => Storage::disk('public')->url($path)
            ]);
        }
        
        return response()->json(['success' => false, 'error' => 'No file uploaded']);
    } catch (Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()]);
    }
})->name('admin.test.upload');

// Reports routes using ReportController
Route::middleware(['auth'])->prefix('admin/reports')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/sales', [ReportController::class, 'salesReport'])->name('admin.reports.sales');
    Route::get('/tickets', [ReportController::class, 'ticketReport'])->name('admin.reports.tickets');
    Route::get('/events', [ReportController::class, 'eventReport'])->name('admin.reports.events');
    Route::get('/customers', [ReportController::class, 'customerReport'])->name('admin.reports.customers');
    Route::get('/print/{type}', [ReportController::class, 'printReport'])->name('admin.reports.print');
});