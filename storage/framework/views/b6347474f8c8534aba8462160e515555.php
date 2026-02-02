<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - TiketEvent Admin</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-50 min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo" class="w-8 h-8">
                    <h1 class="text-xl font-bold text-gray-900">TiketEvent Admin</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/admin" class="text-gray-600 hover:text-gray-900">← Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">📊 Laporan Sistem</h1>
            <p class="text-gray-600">Kelola dan cetak berbagai laporan sistem tiket event</p>
        </div>

        <!-- Report Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Sales Report -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <span class="text-green-600 text-2xl">💰</span>
                    </div>
                    <span class="text-sm text-gray-500">Penjualan</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Penjualan</h3>
                <p class="text-sm text-gray-600 mb-4">Revenue, tiket terjual, dan statistik penjualan per event</p>
                <a href="/admin/reports/sales" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <span>📈</span>
                    Lihat Laporan
                </a>
            </div>

            <!-- Ticket Report -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <span class="text-blue-600 text-2xl">🎫</span>
                    </div>
                    <span class="text-sm text-gray-500">Tiket</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Tiket</h3>
                <p class="text-sm text-gray-600 mb-4">Status verifikasi, tiket aktif, dan riwayat penggunaan</p>
                <a href="/admin/reports/tickets" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <span>🎟️</span>
                    Lihat Laporan
                </a>
            </div>

            <!-- Event Report -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <span class="text-purple-600 text-2xl">📅</span>
                    </div>
                    <span class="text-sm text-gray-500">Event</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Event</h3>
                <p class="text-sm text-gray-600 mb-4">Performa event, tingkat okupansi, dan analisis event</p>
                <a href="/admin/reports/events" class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <span>🎪</span>
                    Lihat Laporan
                </a>
            </div>

            <!-- Customer Report -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <span class="text-orange-600 text-2xl">👥</span>
                    </div>
                    <span class="text-sm text-gray-500">Customer</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Customer</h3>
                <p class="text-sm text-gray-600 mb-4">Data customer, pembelian, dan analisis perilaku</p>
                <a href="/admin/reports/customers" class="inline-flex items-center gap-2 bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <span>👤</span>
                    Lihat Laporan
                </a>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">📊 Statistik Cepat</h2>
            
            <?php
                $totalRevenue = 0;
                $totalTickets = 0;
                $totalEvents = 0;
                $totalCustomers = 0;
                
                try {
                    $totalRevenue = \App\Models\Pemesanan::sum('total_harga') ?? 0;
                    $totalTickets = \App\Models\Tiket::count() ?? 0;
                    $totalEvents = \App\Models\Event::count() ?? 0;
                    $totalCustomers = \App\Models\User::where('role', 'customer')->count() ?? 0;
                } catch (\Exception $e) {
                    // Fallback to 0 if there's any error
                }
            ?>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600 mb-1"><?php echo e(number_format($totalRevenue)); ?></div>
                    <div class="text-sm text-gray-600">Total Revenue (IDR)</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-1"><?php echo e($totalTickets); ?></div>
                    <div class="text-sm text-gray-600">Total Tiket</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600 mb-1"><?php echo e($totalEvents); ?></div>
                    <div class="text-sm text-gray-600">Total Event</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-orange-600 mb-1"><?php echo e($totalCustomers); ?></div>
                    <div class="text-sm text-gray-600">Total Customer</div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">🕒 Aktivitas Terbaru</h2>
            
            <div class="space-y-4">
                <?php
                    $recentOrders = collect();
                    try {
                        $recentOrders = \App\Models\Pemesanan::with(['user', 'event'])
                            ->latest()
                            ->limit(5)
                            ->get();
                    } catch (\Exception $e) {
                        // Fallback to empty collection
                    }
                ?>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 text-sm font-medium"><?php echo e(substr($order->user->name ?? 'U', 0, 1)); ?></span>
                        </div>
                        <div>
                            <div class="font-medium text-gray-900"><?php echo e($order->user->name ?? 'Unknown User'); ?></div>
                            <div class="text-sm text-gray-600">Memesan tiket <?php echo e($order->event->nama_event ?? 'Unknown Event'); ?></div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-medium text-gray-900">Rp <?php echo e(number_format($order->total_harga ?? 0)); ?></div>
                        <div class="text-sm text-gray-500"><?php echo e($order->created_at->diffForHumans()); ?></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-8 text-gray-500">
                    <div class="text-4xl mb-2">📋</div>
                    <p>Belum ada aktivitas terbaru</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body { 
                background: white !important; 
            }
            .no-print { 
                display: none !important; 
            }
        }
    </style>
</body>
</html><?php /**PATH D:\tiket-event-backend\resources\views/admin/reports/index-simple.blade.php ENDPATH**/ ?>