<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Tiket Event</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                    <div class="flex items-center space-x-3 text-gray-600">
                        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-medium">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="font-medium">{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Event Tersedia</h1>
                <p class="text-xl text-blue-100 max-w-2xl mx-auto">Temukan event menarik dan pesan tiket Anda sekarang!</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($events->isEmpty())
            <div class="text-center py-16">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 max-w-md mx-auto">
                    <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <span class="text-4xl">🎭</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Belum Ada Event</h2>
                    <p class="text-gray-600">Saat ini belum ada event yang tersedia. Pantau terus untuk mendapatkan event menarik!</p>
                </div>
            </div>
        @else
            <!-- Events Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($events as $event)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow group">
                        <!-- Event Image -->
                        <div class="relative h-48 overflow-hidden">
                            @if($event->hasBanner())
                                <img src="{{ $event->banner_url }}" alt="{{ $event->nama_event }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 hidden items-center justify-center text-white text-4xl">
                                    🎪
                                </div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-4xl">
                                    🎪
                                </div>
                            @endif
                            
                            <!-- Status Badge -->
                            <div class="absolute top-3 left-3">
                                @if($event->status === 'open')
                                    <span class="inline-flex items-center gap-1 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-medium">
                                        <div class="w-2 h-2 bg-white rounded-full"></div>
                                        Open
                                    </span>
                                @elseif($event->status === 'closed')
                                    <span class="bg-orange-600 text-white px-3 py-1 rounded-full text-xs font-medium">
                                        Closed
                                    </span>
                                @else
                                    <span class="bg-red-600 text-white px-3 py-1 rounded-full text-xs font-medium">
                                        Cancelled
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Event Content -->
                        <div class="p-6">
                            <!-- Event Title -->
                            <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2">{{ $event->nama_event }}</h3>
                            
                            <!-- Event Details -->
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-gray-600 text-sm">
                                    <span class="text-blue-500 mr-2">📅</span>
                                    <span>{{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y') }}</span>
                                </div>
                                <div class="flex items-center text-gray-600 text-sm">
                                    <span class="text-blue-500 mr-2">🕐</span>
                                    <span>{{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($event->waktu_selesai)->format('H:i') }}</span>
                                </div>
                                <div class="flex items-center text-gray-600 text-sm">
                                    <span class="text-blue-500 mr-2">📍</span>
                                    <span class="truncate">{{ $event->lokasi }}</span>
                                </div>
                            </div>

                            <!-- Pricing -->
                            @if($event->kategoriTikets && $event->kategoriTikets->count())
                                <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                                    <div class="text-xs text-gray-500 mb-1 font-medium">Mulai dari</div>
                                    <div class="text-xl font-bold text-blue-600">
                                        Rp {{ number_format($event->kategoriTikets->min('harga'), 0, ',', '.') }}
                                    </div>
                                    @if($event->kategoriTikets->count() > 1)
                                        <div class="text-xs text-gray-500">
                                            +{{ $event->kategoriTikets->count() - 1 }} kategori lainnya
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Action Button -->
                            <a href="{{ route('event.detail', $event->id) }}" 
                               class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-3 rounded-lg font-medium transition-colors">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</body>
</html>
