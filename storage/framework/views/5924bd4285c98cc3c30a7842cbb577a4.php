<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - TiketEvent Admin</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-50 min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo" class="w-8 h-8">
                    <h1 class="text-xl font-bold text-gray-900">TiketEvent Admin</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="<?php echo e(route('admin.reports.index')); ?>" class="text-gray-600 hover:text-gray-900">← Kembali ke Laporan</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">💰 Laporan Penjualan</h1>
                <p class="text-gray-600">Periode: <?php echo e(\Carbon\Carbon::parse($startDate)->format('d/m/Y')); ?> - <?php echo e(\Carbon\Carbon::parse($endDate)->format('d/m/Y')); ?></p>
            </div>
            <div class="flex gap-3 no-print">
                <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    🖨️ Cetak Laporan
                </button>
                <a href="<?php echo e(route('admin.reports.print', ['type' => 'sales'])); ?>?start_date=<?php echo e($startDate); ?>&end_date=<?php echo e($endDate); ?>" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                    📄 Print View
                </a>
            </div>
        </div>

        <!-- Date Filter -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8 no-print">
            <form method="GET" class="flex gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="<?php echo e($startDate); ?>" class="border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="<?php echo e($endDate); ?>" class="border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    Filter
                </button>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Total Revenue</span>
                    <span class="text-green-600">💰</span>
                </div>
                <div class="text-2xl font-bold text-gray-900">Rp <?php echo e(number_format($summary['total_revenue'])); ?></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Total Tiket</span>
                    <span class="text-blue-600">🎫</span>
                </div>
                <div class="text-2xl font-bold text-gray-900"><?php echo e(number_format($summary['total_tickets'])); ?></div>
            </div>
        </div>
    </div>
</body>
</html>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Total Pesanan</span>
                    <span class="text-purple-600">📋</span>
                </div>
                <div class="text-2xl font-bold text-gray-900"><?php echo e(number_format($summary['total_orders'])); ?></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Event Aktif</span>
                    <span class="text-orange-600">🎪</span>
                </div>
                <div class="text-2xl font-bold text-gray-900"><?php echo e(number_format($summary['total_events'])); ?></div>
            </div>
        </div>

        <!-- Sales Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">📊 Detail Penjualan per Event</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiket Terjual</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pesanan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $salesData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900"><?php echo e($item['event']->nama_event); ?></div>
                                <div class="text-sm text-gray-500"><?php echo e($item['event']->lokasi); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo e(\Carbon\Carbon::parse($item['event']->tanggal_event)->format('d/m/Y')); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <?php echo e(number_format($item['total_tickets'])); ?> tiket
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo e(number_format($item['total_orders'])); ?> pesanan
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-lg font-semibold text-green-600">
                                    Rp <?php echo e(number_format($item['total_revenue'])); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <div class="text-4xl mb-4">📊</div>
                                <div class="text-lg font-medium mb-2">Tidak ada data penjualan</div>
                                <div class="text-sm">Belum ada penjualan pada periode yang dipilih</div>
                            </td>
                        </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body { 
                background: white !important; 
                font-size: 12px;
            }
            .no-print { 
                display: none !important; 
            }
            .bg-gray-50 {
                background: #f9fafb !important;
            }
            table {
                page-break-inside: avoid;
            }
        }
    </style>
</body>
</html><?php /**PATH D:\tiket-event-backend\resources\views/admin/reports/sales.blade.php ENDPATH**/ ?>