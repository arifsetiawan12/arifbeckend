<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran - TiketEvent</title>
    <meta name="description" content="Selesaikan pembayaran tiket event Anda dengan aman dan mudah">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-primary-50 via-white to-secondary-50 min-h-screen">
    
    <!-- Modern Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-content">
                <!-- Brand -->
                <div class="navbar-brand">
                    <x-icons name="ticket" class="icon-lg text-primary-600" />
                    <span>TiketEvent</span>
                </div>

                <!-- Progress Indicator -->
                <div class="hidden md:flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-success-500 rounded-full flex items-center justify-center">
                            <x-icons name="check" class="icon-sm text-white" />
                        </div>
                        <span class="text-sm font-medium text-gray-600">Pilih Event</span>
                    </div>
                    <div class="w-8 h-0.5 bg-success-500"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center">
                            <span class="text-sm font-bold text-white">2</span>
                        </div>
                        <span class="text-sm font-medium text-primary-600">Pembayaran</span>
                    </div>
                    <div class="w-8 h-0.5 bg-gray-300"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                            <span class="text-sm font-bold text-gray-500">3</span>
                        </div>
                        <span class="text-sm font-medium text-gray-500">Selesai</span>
                    </div>
                </div>

                <!-- Back Button -->
                <button onclick="history.back()" class="btn btn-secondary">
                    <x-icons name="chevron-left" class="icon-sm" />
                    Kembali
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Payment Methods -->
            <div class="lg:col-span-2">
                <div class="card">
                    <div class="card-header">
                        <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                            <x-icons name="credit-card" class="icon text-primary-600" />
                            Pilih Metode Pembayaran
                        </h1>
                        <p class="text-gray-600 mt-1">Pilih metode pembayaran yang paling nyaman untuk Anda</p>
                    </div>
                    <div class="card-body space-y-4">
                        
                        <!-- Payment Form -->
                        <form id="payment-form" action="{{ route('customer.payment.process') }}" method="POST" enctype="multipart/form-data" style="display: none;">
                            @csrf
                            <input type="hidden" name="event_id" id="form-event-id">
                            <input type="hidden" name="kategori_id" id="form-kategori-id">
                            <input type="hidden" name="jumlah_tiket" value="1">
                            <input type="hidden" name="payment_method" id="form-payment-method">
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Upload Bukti Transfer <span class="text-red-500">*</span>
                                    </label>
                                    <div class="upload-area" id="upload-area">
                                        <input type="file" name="bukti_transfer" id="bukti_transfer" accept="image/*" required class="hidden">
                                        <div class="upload-placeholder" id="upload-placeholder">
                                            <x-icons name="cloud-upload" class="w-12 h-12 text-gray-400 mb-3" />
                                            <p class="text-gray-600 font-medium">Klik untuk upload bukti transfer</p>
                                            <p class="text-sm text-gray-500">PNG, JPG hingga 5MB</p>
                                        </div>
                                        <div class="upload-preview" id="upload-preview" style="display: none;">
                                            <img id="preview-image" class="w-full h-48 object-cover rounded-lg mb-3">
                                            <p class="text-sm text-gray-600" id="file-name"></p>
                                            <button type="button" class="btn btn-ghost btn-sm mt-2" onclick="removeFile()">
                                                <x-icons name="trash" class="icon-sm" />
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-warning">
                                    <x-icons name="bell" class="icon text-warning-600" />
                                    <div>
                                        <h4 class="font-medium">Informasi Penting</h4>
                                        <ul class="text-sm mt-1 space-y-1">
                                            <li>• Upload bukti transfer yang jelas dan dapat dibaca</li>
                                            <li>• Pastikan nominal transfer sesuai dengan total pembayaran</li>
                                            <li>• Tiket akan diverifikasi admin dalam 1x24 jam</li>
                                            <li>• Anda akan mendapat notifikasi setelah verifikasi selesai</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="flex gap-3">
                                    <button type="button" class="btn btn-secondary flex-1" onclick="hidePaymentForm()">
                                        <x-icons name="chevron-left" class="icon-sm" />
                                        Kembali
                                    </button>
                                    <button type="submit" class="btn btn-primary flex-1" id="submit-payment">
                                        <span id="submit-text">
                                            <x-icons name="check" class="icon-sm" />
                                            Konfirmasi Pembayaran
                                        </span>
                                        <span id="loading-text" style="display: none;">
                                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Memproses...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Bank Transfer -->
                        <div class="payment-method-group">
                            <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                                <x-icons name="credit-card" class="icon text-primary-600" />
                                Transfer Bank
                            </h3>
                            <div class="space-y-3">
                                <label class="payment-method-card" for="bca">
                                    <input type="radio" id="bca" name="payment_method" value="bca" class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                                <span class="text-blue-600 font-bold text-sm">BCA</span>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">Bank Central Asia</h4>
                                                <p class="text-sm text-gray-600">Transfer melalui ATM, Mobile Banking, atau Internet Banking</p>
                                            </div>
                                        </div>
                                        <div class="payment-method-radio"></div>
                                    </div>
                                </label>

                                <label class="payment-method-card" for="mandiri">
                                    <input type="radio" id="mandiri" name="payment_method" value="mandiri" class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                                                <span class="text-yellow-600 font-bold text-xs">MDR</span>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">Bank Mandiri</h4>
                                                <p class="text-sm text-gray-600">Transfer melalui ATM, Mobile Banking, atau Internet Banking</p>
                                            </div>
                                        </div>
                                        <div class="payment-method-radio"></div>
                                    </div>
                                </label>

                                <label class="payment-method-card" for="bni">
                                    <input type="radio" id="bni" name="payment_method" value="bni" class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                                                <span class="text-orange-600 font-bold text-sm">BNI</span>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">Bank Negara Indonesia</h4>
                                                <p class="text-sm text-gray-600">Transfer melalui ATM, Mobile Banking, atau Internet Banking</p>
                                            </div>
                                        </div>
                                        <div class="payment-method-radio"></div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- E-Wallet -->
                        <div class="payment-method-group">
                            <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                                <x-icons name="phone" class="icon text-success-600" />
                                E-Wallet
                            </h3>
                            <div class="space-y-3">
                                <label class="payment-method-card" for="gopay">
                                    <input type="radio" id="gopay" name="payment_method" value="gopay" class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                                <span class="text-green-600 font-bold text-xs">GP</span>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">GoPay</h4>
                                                <p class="text-sm text-gray-600">Bayar langsung dengan saldo GoPay</p>
                                            </div>
                                        </div>
                                        <div class="payment-method-radio"></div>
                                    </div>
                                </label>

                                <label class="payment-method-card" for="ovo">
                                    <input type="radio" id="ovo" name="payment_method" value="ovo" class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                                <span class="text-purple-600 font-bold text-sm">OVO</span>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">OVO</h4>
                                                <p class="text-sm text-gray-600">Bayar dengan saldo OVO atau OVO PayLater</p>
                                            </div>
                                        </div>
                                        <div class="payment-method-radio"></div>
                                    </div>
                                </label>

                                <label class="payment-method-card" for="dana">
                                    <input type="radio" id="dana" name="payment_method" value="dana" class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                                <span class="text-blue-600 font-bold text-xs">DANA</span>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">DANA</h4>
                                                <p class="text-sm text-gray-600">Bayar dengan saldo DANA</p>
                                            </div>
                                        </div>
                                        <div class="payment-method-radio"></div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- QRIS -->
                        <div class="payment-method-group">
                            <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                                <x-icons name="qr-code" class="icon text-warning-600" />
                                QRIS
                            </h3>
                            <label class="payment-method-card" for="qris">
                                <input type="radio" id="qris" name="payment_method" value="qris" class="sr-only">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                                            <span class="text-red-600 text-xl">💳</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">E-Wallet</h4>
                                            <p class="text-sm text-gray-600">Transfer melalui aplikasi e-wallet atau mobile banking</p>
                                        </div>
                                    </div>
                                    <div class="payment-method-radio"></div>
                                </div>
                            </label>
                        </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="sticky top-24">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                <x-icons name="ticket" class="icon text-primary-600" />
                                Ringkasan Pesanan
                            </h2>
                        </div>
                        <div class="card-body space-y-4">
                            <!-- Event Info -->
                            <div class="p-4 bg-gray-50 rounded-xl">
                                <h3 class="font-semibold text-gray-900 mb-2" id="event-name">Loading...</h3>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <x-icons name="ticket" class="icon-sm" />
                                        <span id="ticket-category">Loading...</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <x-icons name="calendar" class="icon-sm" />
                                        <span>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Price Breakdown -->
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Harga Tiket</span>
                                    <span class="font-medium" id="ticket-price">Rp 0</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Jumlah</span>
                                    <span class="font-medium">1 tiket</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Biaya Admin</span>
                                    <span class="font-medium">Rp 2.500</span>
                                </div>
                                <hr class="border-gray-200">
                                <div class="flex justify-between items-center text-lg font-bold">
                                    <span class="text-gray-900">Total</span>
                                    <span class="text-primary-600" id="total-price">Rp 0</span>
                                </div>
                            </div>

                            <!-- Info Aplikasi Mobile -->
                            <div class="alert alert-info">
                                <x-icons name="phone" class="icon text-primary-600" />
                                <div>
                                    <h4 class="font-medium">Gunakan Aplikasi Mobile</h4>
                                    <p class="text-sm mt-1">Untuk pengalaman terbaik, kami merekomendasikan menggunakan aplikasi mobile TiketEvent untuk proses pembayaran dan pengelolaan tiket.</p>
                                </div>
                            </div>

                            <!-- Security Info -->
                            <div class="alert alert-info">
                                <x-icons name="check" class="icon text-primary-600" />
                                <div>
                                    <h4 class="font-medium">Pembayaran Aman</h4>
                                    <p class="text-sm mt-1">Transaksi Anda dilindungi dengan enkripsi SSL 256-bit</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Help Card -->
                    <div class="card mt-6">
                        <div class="card-body text-center">
                            <x-icons name="phone" class="w-12 h-12 mx-auto text-gray-400 mb-3" />
                            <h3 class="font-semibold text-gray-900 mb-2">Butuh Bantuan?</h3>
                            <p class="text-sm text-gray-600 mb-4">Tim customer service kami siap membantu Anda 24/7</p>
                            <button class="btn btn-ghost w-full">
                                <x-icons name="phone" class="icon-sm" />
                                Hubungi CS
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .payment-method-card {
            @apply block p-4 border-2 border-gray-200 rounded-xl cursor-pointer transition-all duration-200 hover:border-primary-300 hover:shadow-soft;
        }

        .payment-method-card input:checked + div .payment-method-radio::after {
            content: '';
            @apply w-3 h-3 bg-primary-600 rounded-full;
        }

        .payment-method-radio {
            @apply w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center;
        }

        .payment-method-card input:checked ~ * .payment-method-radio {
            @apply border-primary-600;
        }

        .payment-method-card input:checked {
            @apply border-primary-600 bg-primary-50;
        }

        .payment-method-group {
            @apply pb-6 border-b border-gray-200 last:border-b-0 last:pb-0;
        }

        .upload-area {
            @apply border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer transition-colors hover:border-primary-400 hover:bg-primary-50;
        }

        .upload-area.dragover {
            @apply border-primary-500 bg-primary-100;
        }

        .upload-preview img {
            @apply border border-gray-200;
        }
    </style>

    <!-- JavaScript -->
    <script>
        let orderData = {};

        // Load order data from session storage
        function loadOrderData() {
            const eventId = sessionStorage.getItem('eventId');
            const eventName = sessionStorage.getItem('eventName');
            const ticketName = sessionStorage.getItem('ticketName');
            const ticketPrice = parseInt(sessionStorage.getItem('ticketPrice')) || 0;
            const kategoriId = sessionStorage.getItem('kategoriId');

            if (eventId && eventName && ticketName && ticketPrice && kategoriId) {
                orderData = {
                    eventId,
                    eventName,
                    ticketName,
                    ticketPrice,
                    kategoriId,
                    adminFee: 2500,
                    total: ticketPrice + 2500
                };

                // Update UI
                document.getElementById('event-name').textContent = eventName;
                document.getElementById('ticket-category').textContent = ticketName;
                document.getElementById('ticket-price').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(ticketPrice);
                document.getElementById('total-price').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(orderData.total);
            } else {
                // Show error message instead of redirect
                document.querySelector('.max-w-6xl').innerHTML = `
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-red-600 text-4xl">⚠️</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Data Pesanan Tidak Ditemukan</h3>
                        <p class="text-gray-600 mb-6">Silakan pilih tiket dari halaman event atau tiket Anda terlebih dahulu.</p>
                        <div class="flex gap-3 justify-center">
                            <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">
                                Pilih Event
                            </a>
                            <a href="{{ route('customer.my-tickets') }}" class="btn btn-secondary">
                                Lihat Tiket Saya
                            </a>
                        </div>
                    </div>
                `;
            }
        }

        // Payment method selection
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const method = this.value;
                showPaymentForm(method);
            });
        });

        function showPaymentForm(method) {
            // Hide payment methods
            document.querySelectorAll('.payment-method-group').forEach(group => {
                group.style.display = 'none';
            });
            
            // Show payment form
            const paymentForm = document.getElementById('payment-form');
            paymentForm.style.display = 'block';
            
            // Set payment method
            document.getElementById('form-payment-method').value = method;
            document.getElementById('form-event-id').value = sessionStorage.getItem('eventId');
            document.getElementById('form-kategori-id').value = sessionStorage.getItem('kategoriId');
            
            // Update form title
            const methodName = getMethodName(method);
            document.querySelector('.card-header h1').innerHTML = `
                <svg class="icon text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
                Pembayaran via ${methodName}
            `;
        }

        function hidePaymentForm() {
            // Show payment methods
            document.querySelector('.card').style.display = 'block';
            
            // Hide payment form
            document.getElementById('payment-form').style.display = 'none';
            
            // Reset form title
            document.querySelector('.card-header h1').innerHTML = `
                <svg class="icon text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
                Pilih Metode Pembayaran
            `;
            
            // Clear form
            document.getElementById('bukti_transfer').value = '';
            removeFile();
        }

        // File upload handling
        const uploadArea = document.getElementById('upload-area');
        const fileInput = document.getElementById('bukti_transfer');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        const uploadPreview = document.getElementById('upload-preview');
        const previewImage = document.getElementById('preview-image');
        const fileName = document.getElementById('file-name');

        uploadArea.addEventListener('click', () => fileInput.click());

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFile(e.target.files[0]);
            }
        });

        function handleFile(file) {
            if (!file.type.startsWith('image/')) {
                alert('Hanya file gambar yang diperbolehkan!');
                return;
            }

            if (file.size > 5 * 1024 * 1024) { // 5MB
                alert('Ukuran file maksimal 5MB!');
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                previewImage.src = e.target.result;
                fileName.textContent = file.name;
                uploadPlaceholder.style.display = 'none';
                uploadPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        function removeFile() {
            fileInput.value = '';
            uploadPlaceholder.style.display = 'block';
            uploadPreview.style.display = 'none';
            previewImage.src = '';
            fileName.textContent = '';
        }

        function getMethodName(method) {
            const names = {
                'bca': 'BCA',
                'mandiri': 'Mandiri',
                'bni': 'BNI',
                'gopay': 'GoPay',
                'ovo': 'OVO',
                'dana': 'DANA',
                'qris': 'QRIS'
            };
            return names[method] || method.toUpperCase();
        }

        function getPaymentInstructions(method) {
            return `
                <div class="alert alert-info">
                    <svg class="icon text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <div>
                        <h4 class="font-medium">Pembayaran via Aplikasi Mobile</h4>
                        <p class="text-sm mt-1">Untuk melanjutkan pembayaran dengan ${getMethodName(method)}, silakan gunakan aplikasi mobile TiketEvent. Proses pembayaran yang aman dan mudah tersedia di aplikasi mobile kami.</p>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <p class="text-sm text-gray-600 mb-4">Download aplikasi TiketEvent untuk melanjutkan:</p>
                    <div class="flex gap-3 justify-center">
                        <a href="#" class="btn btn-secondary">
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09l.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                            </svg>
                            App Store
                        </a>
                        <a href="#" class="btn btn-secondary">
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3,20.5V3.5C3,2.91 3.34,2.39 3.84,2.15L13.69,12L3.84,21.85C3.34,21.61 3,21.09 3,20.5M16.81,15.12L6.05,21.34L14.54,12.85L16.81,15.12M20.16,10.81C20.5,11.08 20.75,11.5 20.75,12C20.75,12.5 20.53,12.9 20.18,13.18L17.89,14.5L15.39,12L17.89,9.5L20.16,10.81M6.05,2.66L16.81,8.88L14.54,11.15L6.05,2.66Z"/>
                            </svg>
                            Play Store
                        </a>
                    </div>
                </div>
            `;
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadOrderData();
            setupFormSubmission();
        });

        // Enhanced form submission with error handling
        function setupFormSubmission() {
            const form = document.getElementById('payment-form');
            const submitBtn = document.getElementById('submit-payment');
            const submitText = document.getElementById('submit-text');
            const loadingText = document.getElementById('loading-text');

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Validate form
                if (!validateForm()) {
                    return;
                }

                // Show loading state
                submitBtn.disabled = true;
                submitText.style.display = 'none';
                loadingText.style.display = 'flex';

                try {
                    const formData = new FormData(form);
                    
                    // Ensure CSRF token is included
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    if (csrfToken) {
                        formData.append('_token', csrfToken);
                    }
                    
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    });

                    const responseData = await response.json();

                    if (response.ok && responseData.success) {
                        // Success - show success message and redirect
                        showSuccessModal(responseData.message, responseData.data.kode_booking);
                        setTimeout(() => {
                            window.location.href = responseData.data.redirect_url;
                        }, 2000);
                    } else {
                        // Handle server errors
                        let errorMessage = responseData.message || 'Terjadi kesalahan pada server';
                        
                        if (responseData.errors) {
                            // Validation errors
                            const errorList = Object.values(responseData.errors).flat();
                            errorMessage = errorList.join(', ');
                        }
                        
                        throw new Error(`Server error (${response.status}): ${errorMessage}`);
                    }
                } catch (error) {
                    console.error('Upload error:', error);
                    showErrorModal(error.message);
                } finally {
                    // Reset button state
                    submitBtn.disabled = false;
                    submitText.style.display = 'flex';
                    loadingText.style.display = 'none';
                }
            });
        }

        function validateForm() {
            const buktiTransfer = document.getElementById('bukti_transfer');
            
            if (!buktiTransfer.files || buktiTransfer.files.length === 0) {
                showErrorModal('Silakan upload bukti transfer terlebih dahulu');
                return false;
            }

            const file = buktiTransfer.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB
            
            if (file.size > maxSize) {
                showErrorModal('Ukuran file terlalu besar. Maksimal 5MB');
                return false;
            }

            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                showErrorModal('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG');
                return false;
            }

            return true;
        }

        function showSuccessModal(message, kodeBooking) {
            // Create success modal
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-lg p-6 max-w-md mx-4">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Pembayaran Berhasil!</h3>
                    </div>
                    <p class="text-gray-600 mb-4">${message}</p>
                    <div class="bg-gray-50 rounded-lg p-3 mb-4">
                        <p class="text-sm text-gray-600">Kode Booking:</p>
                        <p class="font-mono font-bold text-gray-900">${kodeBooking}</p>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">Anda akan diarahkan ke halaman tiket dalam beberapa detik...</p>
                    <button onclick="this.closest('.fixed').remove(); window.location.href='{{ route("customer.my-tickets") }}'" class="btn btn-primary w-full">
                        Lihat Tiket Saya
                    </button>
                </div>
            `;
            
            document.body.appendChild(modal);
        }

        function showErrorModal(message) {
            // Create error modal
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-lg p-6 max-w-md mx-4">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Error Upload Bukti Pembayaran</h3>
                    </div>
                    <p class="text-gray-600 mb-4">${message}</p>
                    <div class="text-sm text-gray-500 mb-4">
                        <p class="font-medium mb-2">Pastikan:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Koneksi internet stabil</li>
                            <li>Server backend berjalan</li>
                            <li>File gambar valid (JPG/PNG, max 5MB)</li>
                        </ul>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="this.closest('.fixed').remove()" class="btn btn-secondary flex-1">
                            OK
                        </button>
                        <button onclick="retryUpload()" class="btn btn-primary flex-1">
                            Coba Lagi
                        </button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
        }

        function retryUpload() {
            // Close error modal
            const modal = document.querySelector('.fixed.inset-0');
            if (modal) {
                modal.remove();
            }
            
            // Retry form submission
            const form = document.getElementById('payment-form');
            form.dispatchEvent(new Event('submit'));
        }
    </script>
</body>
</html>
