<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - TiketEvent</title>
    <meta name="description" content="Lihat dan kelola tiket event Anda">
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

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('customer.dashboard') }}" class="text-gray-600 hover:text-primary-600 transition-colors">
                        Dashboard
                    </a>
                    <a href="{{ route('customer.my-tickets') }}" class="text-primary-600 font-medium">
                        Tiket Saya
                    </a>
                </div>

                <!-- User Menu -->
                <div class="flex items-center gap-4">
                    <div class="text-sm text-gray-600">
                        Halo, {{ Auth::user()->name }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn btn-ghost">
                            <x-icons name="logout" class="icon-sm" />
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2 flex items-center gap-3">
                <x-icons name="ticket" class="icon-lg text-primary-600" />
                Tiket Saya
            </h1>
            <p class="text-gray-600">Kelola dan lihat semua tiket event Anda</p>
            
            <!-- Debug Info -->
            <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h4 class="font-semibold text-blue-800 mb-2">Debug Info:</h4>
                <p class="text-sm text-blue-700">User: {{ Auth::user()->name }} (ID: {{ Auth::id() }})</p>
                <p class="text-sm text-blue-700">Total Tikets: {{ $tikets->count() }}</p>
                @if($tikets->count() > 0)
                    <p class="text-sm text-blue-700">Tiket Codes: 
                        @foreach($tikets as $t)
                            {{ $t->kode_tiket }}{{ !$loop->last ? ', ' : '' }}
                        @endforeach
                    </p>
                @endif
            </div>
        </div>

        <!-- Ticket Status Tabs -->
        <div class="mb-6">
            <div class="flex flex-wrap gap-2">
                <button class="ticket-tab active" data-status="all">
                    <span class="tab-icon">📋</span>
                    Semua
                    <span class="tab-count" id="count-all">0</span>
                </button>
                <button class="ticket-tab" data-status="active">
                    <span class="tab-icon">✅</span>
                    Aktif
                    <span class="tab-count" id="count-active">0</span>
                </button>
                <button class="ticket-tab" data-status="used">
                    <span class="tab-icon">🎫</span>
                    Sudah Digunakan
                    <span class="tab-count" id="count-used">0</span>
                </button>
                <button class="ticket-tab" data-status="expired">
                    <span class="tab-icon">⏰</span>
                    Expired
                    <span class="tab-count" id="count-expired">0</span>
                </button>
            </div>
        </div>

        <!-- Tickets Container -->
        <div id="tickets-container">
            @if($tikets->isEmpty())
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <x-icons name="ticket" class="w-12 h-12 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Tiket</h3>
                    <p class="text-gray-600 mb-6">Anda belum memiliki tiket event. Mulai jelajahi event menarik!</p>
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">
                        <x-icons name="search" class="icon-sm" />
                        Jelajahi Event
                    </a>
                </div>
            @else
                <!-- Tickets List -->
                <div class="space-y-4">
                    @foreach($tikets as $tiket)
                        <div class="ticket-card">
                            <!-- Simple ticket display for debugging -->
                            <div class="p-6 bg-white rounded-lg border">
                                <h3 class="text-xl font-bold mb-2">{{ $tiket->pemesanan->event->nama_event }}</h3>
                                <p class="text-gray-600 mb-2">Kode: {{ $tiket->kode_tiket }}</p>
                                <p class="text-gray-600 mb-2">Status: {{ $tiket->display_status }}</p>
                                <p class="text-gray-600 mb-2">Kategori: {{ $tiket->pemesanan->kategoriTiket->nama_kategori }}</p>
                                <p class="text-gray-600">Tanggal: {{ $tiket->pemesanan->event->tanggal_event }}</p>
                                
                                <!-- Status Badge -->
                                <span class="inline-block mt-3 px-3 py-1 rounded-full text-sm font-bold {{ $tiket->status_color === 'success' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $tiket->display_status }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Ticket Detail Modal -->
    <div class="modal-overlay hidden" id="ticketModal">
        <div class="modal-content max-w-md">
            <div class="modal-header">
                <h3 class="text-lg font-semibold text-gray-900">Detail Tiket</h3>
                <button onclick="closeTicketModal()" class="text-gray-400 hover:text-gray-600">
                    <x-icons name="close" class="w-6 h-6" />
                </button>
            </div>
            <div class="modal-body" id="ticketModalContent">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <style>
        .ticket-tab {
            @apply flex items-center gap-2 px-4 py-2 rounded-lg border-2 border-gray-200 bg-white text-gray-600 hover:border-primary-300 hover:text-primary-600 transition-all duration-200;
        }

        .ticket-tab.active {
            @apply border-primary-600 bg-primary-50 text-primary-600;
        }

        .tab-icon {
            @apply text-lg;
        }

        .tab-count {
            @apply bg-gray-200 text-gray-700 text-xs px-2 py-1 rounded-full min-w-[20px] text-center;
        }

        .ticket-tab.active .tab-count {
            @apply bg-primary-200 text-primary-800;
        }

        .ticket-card {
            @apply bg-white rounded-xl border border-gray-200 p-6 hover:shadow-medium transition-all duration-200 cursor-pointer;
        }

        .ticket-card:hover {
            @apply border-primary-300;
        }

        .ticket-status {
            @apply inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide;
        }

        .ticket-status.success {
            @apply bg-green-100 text-green-800;
        }

        .ticket-status.warning {
            @apply bg-yellow-100 text-yellow-800;
        }

        .ticket-status.danger {
            @apply bg-red-100 text-red-800;
        }

        .ticket-status.info {
            @apply bg-blue-100 text-blue-800;
        }

        .ticket-status.secondary {
            @apply bg-gray-100 text-gray-800;
        }

        .payment-status {
            @apply inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium;
        }

        .payment-status.pending {
            @apply bg-yellow-100 text-yellow-800;
        }

        .payment-status.verified {
            @apply bg-green-100 text-green-800;
        }

        .payment-status.rejected {
            @apply bg-red-100 text-red-800;
        }

        .spinner {
            @apply border-4 border-gray-200 border-t-primary-600 rounded-full animate-spin;
        }

        .spinner-lg {
            @apply w-8 h-8;
        }
    </style>

    <!-- JavaScript -->
    <script>
        // Handle file upload forms
        document.querySelectorAll('.upload-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                
                submitBtn.textContent = 'Uploading...';
                submitBtn.disabled = true;
                
                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        }
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        alert('Bukti transfer berhasil diupload!');
                        location.reload();
                    } else {
                        alert('Gagal upload: ' + (result.message || 'Unknown error'));
                    }
                } catch (error) {
                    alert('Terjadi kesalahan: ' + error.message);
                } finally {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            });
        });

        function closeTicketModal() {
            document.getElementById('ticketModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('ticketModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeTicketModal();
            }
        });

        // Function to go to payment page from ticket
        function goToPaymentFromTicket(eventId, eventName, ticketName, price, kategoriId) {
            // Store order data in session storage
            sessionStorage.setItem('eventId', eventId);
            sessionStorage.setItem('eventName', eventName);
            sessionStorage.setItem('ticketName', ticketName);
            sessionStorage.setItem('ticketPrice', price);
            sessionStorage.setItem('kategoriId', kategoriId);
            
            // Redirect to payment page
            window.location.href = "{{ route('customer.payment') }}";
        }
    </script>
</body>
</html>