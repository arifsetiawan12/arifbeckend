<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($event->nama_event); ?> - TiketEvent</title>
    <meta name="description" content="Detail event <?php echo e($event->nama_event); ?> - Booking tiket sekarang di TiketEvent">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gradient-to-br from-slate-50 to-gray-100 min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-sm border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl flex items-center justify-center shadow-sm">
                        <span class="text-white text-lg font-semibold">T</span>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900">TiketEvent</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center space-x-3 text-gray-600">
                        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-medium">
                            <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                        </div>
                        <span class="font-medium"><?php echo e(Auth::user()->name); ?></span>
                    </div>
                    <a href="<?php echo e(route('customer.dashboard')); ?>" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                        <span>←</span>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Event Header Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            <!-- Event Banner -->
            <div class="relative h-64 md:h-80 bg-gradient-to-r from-gray-800 to-gray-900">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->hasBanner()): ?>
                    <img 
                        src="<?php echo e($event->banner_url); ?>" 
                        alt="<?php echo e($event->nama_event); ?>" 
                        class="w-full h-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <!-- Fallback Banner -->
                <div class="absolute inset-0 flex items-center justify-center text-white <?php echo e($event->hasBanner() ? 'hidden' : ''); ?>">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl">🎪</span>
                        </div>
                        <h3 class="text-2xl font-semibold"><?php echo e($event->nama_event); ?></h3>
                    </div>
                </div>

                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/20"></div>
                
                <!-- Status Badge -->
                <div class="absolute top-6 right-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->status === 'open'): ?>
                        <span class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-full text-sm font-medium">
                            <div class="w-2 h-2 bg-white rounded-full"></div>
                            Tersedia
                        </span>
                    <?php elseif($event->status === 'closed'): ?>
                        <span class="inline-flex items-center bg-orange-600 text-white px-4 py-2 rounded-full text-sm font-medium">
                            Ditutup
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center bg-red-600 text-white px-4 py-2 rounded-full text-sm font-medium">
                            Dibatalkan
                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Event Info -->
            <div class="p-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    <?php echo e($event->nama_event); ?>

                </h1>
                
                <!-- Quick Info Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-blue-600 text-lg">📅</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Tanggal</p>
                            <p class="text-sm font-semibold text-gray-900">
                                <?php echo e(\Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d M Y')); ?>

                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <span class="text-green-600 text-lg">🕐</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Waktu</p>
                            <p class="text-sm font-semibold text-gray-900">
                                <?php echo e($event->waktu_mulai); ?> WIB
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                            <span class="text-orange-600 text-lg">📍</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Lokasi</p>
                            <p class="text-sm font-semibold text-gray-900 truncate">
                                <?php echo e(Str::limit($event->lokasi, 20)); ?>

                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <span class="text-purple-600 text-lg">👥</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Kapasitas</p>
                            <p class="text-sm font-semibold text-gray-900">
                                <?php echo e($event->kapasitas ? number_format($event->kapasitas) : 'Unlimited'); ?>

                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Event Description -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->deskripsi): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Tentang Event</h2>
                    <p class="text-gray-700 leading-relaxed"><?php echo e($event->deskripsi); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Event Details -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Detail Event</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mt-1">
                                    <span class="text-blue-600 text-sm">📅</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Tanggal & Waktu</p>
                                    <p class="text-gray-600 text-sm">
                                        <?php echo e(\Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('l, d F Y')); ?>

                                    </p>
                                    <p class="text-gray-600 text-sm">
                                        <?php echo e($event->waktu_mulai); ?> - <?php echo e($event->waktu_selesai); ?> WIB
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mt-1">
                                    <span class="text-orange-600 text-sm">📍</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Lokasi</p>
                                    <p class="text-gray-600 text-sm"><?php echo e($event->lokasi); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mt-1">
                                    <span class="text-purple-600 text-sm">👥</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Kapasitas</p>
                                    <p class="text-gray-600 text-sm">
                                        <?php echo e($event->kapasitas ? number_format($event->kapasitas) . ' orang' : 'Tidak terbatas'); ?>

                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mt-1">
                                    <span class="text-green-600 text-sm">🎫</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Status</p>
                                    <p class="text-gray-600 text-sm capitalize"><?php echo e($event->status); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Ticket Booking -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->kategoriTikets && $event->kategoriTikets->count()): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">Pilih Tiket</h2>
                        <p class="text-sm text-gray-600 mb-6">Pilih kategori tiket yang sesuai</p>
                        
                        <div class="space-y-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $event->kategoriTikets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-xl p-4 hover:border-blue-300 hover:shadow-sm transition-all">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h3 class="font-semibold text-gray-900">
                                            <?php echo e($kategori->nama_kategori); ?>

                                        </h3>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kategori->benefit): ?>
                                        <p class="text-sm text-gray-600 mt-1"><?php echo e($kategori->benefit); ?></p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xl font-bold text-blue-600">
                                            Rp <?php echo e(number_format($kategori->harga, 0, ',', '.')); ?>

                                        </p>
                                    </div>
                                </div>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kategori->kuota): ?>
                                <div class="flex items-center gap-2 mb-3 text-sm text-gray-600">
                                    <span>👥</span>
                                    <span>Tersisa <?php echo e($kategori->kuota); ?> tiket</span>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <button 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium transition-colors"
                                    onclick="goToPayment('<?php echo e($event->nama_event); ?>', '<?php echo e($kategori->nama_kategori); ?>', <?php echo e($kategori->harga); ?>, <?php echo e($kategori->id); ?>)"
                                >
                                    Pesan Sekarang
                                </button>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <span class="text-gray-400 text-2xl">🎫</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Tiket Belum Tersedia</h3>
                        <p class="text-gray-600 text-sm">Kategori tiket untuk event ini belum ditambahkan.</p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <!-- Event Organizer Info -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Penyelenggara</h3>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl flex items-center justify-center">
                                <span class="text-white font-semibold">T</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">TiketEvent</p>
                                <p class="text-sm text-gray-600">Event Organizer</p>
                            </div>
                        </div>
                        <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg text-sm font-medium transition-colors">
                            Hubungi Penyelenggara
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Confirmation Modal -->
    <div class="fixed inset-0 bg-black/50 hidden z-50" id="bookingModal">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">Konfirmasi Pemesanan</h3>
                    <button onclick="closeBookingModal()" class="w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center text-gray-600 transition-colors">
                        ✕
                    </button>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-4 mb-6">
                    <h4 class="font-semibold text-gray-900 mb-3">Detail Tiket</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Event:</span>
                            <span class="font-medium text-gray-900" id="modalEventName"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kategori:</span>
                            <span class="font-medium text-gray-900" id="modalTicketName"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harga:</span>
                            <span class="font-bold text-blue-600" id="modalTicketPrice"></span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-blue-50 rounded-xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <span class="text-blue-600 text-xs">ℹ️</span>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">Informasi Penting</h4>
                            <p class="text-sm text-gray-700">Untuk pengalaman terbaik, kami merekomendasikan menggunakan aplikasi mobile TiketEvent untuk proses pembayaran dan pengelolaan tiket.</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-lg font-medium transition-colors" onclick="closeBookingModal()">
                        Batal
                    </button>
                    <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium transition-colors" onclick="proceedToPayment()">
                        Lanjut Bayar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        let selectedTicketData = {};

        function goToPayment(eventName, ticketName, price, kategoriId) {
            selectedTicketData = {
                eventId: <?php echo e($event->id); ?>,
                eventName: eventName,
                ticketName: ticketName,
                price: price,
                kategoriId: kategoriId
            };

            document.getElementById('modalEventName').textContent = eventName;
            document.getElementById('modalTicketName').textContent = ticketName;
            document.getElementById('modalTicketPrice').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(price);

            document.getElementById('bookingModal').classList.remove('hidden');
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').classList.add('hidden');
        }

        function proceedToPayment() {
            // Store order data in session storage
            sessionStorage.setItem('eventId', selectedTicketData.eventId);
            sessionStorage.setItem('eventName', selectedTicketData.eventName);
            sessionStorage.setItem('ticketName', selectedTicketData.ticketName);
            sessionStorage.setItem('ticketPrice', selectedTicketData.price);
            sessionStorage.setItem('kategoriId', selectedTicketData.kategoriId);
            
            // Redirect to payment page
            window.location.href = "<?php echo e(route('customer.payment')); ?>";
        }

        function goBackToEvent() {
            closeBookingModal();
            window.location.href = "<?php echo e(route('customer.dashboard')); ?>";
        }

        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBookingModal();
            }
        });
    </script>
</body>
</html>
<?php /**PATH D:\tiket-event-backend\resources\views/customer/event-detail.blade.php ENDPATH**/ ?>