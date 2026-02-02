<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tiket - TiketEvent Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-8 h-8">
                    <h1 class="text-xl font-bold text-gray-900">TiketEvent Admin</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.reports.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali ke Laporan</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">🎫 Laporan Tiket</h1>
                <p class="text-gray-600">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
            </div>
            <div class="flex gap-3 no-print">
                <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    🖨️ Cetak Laporan
                </button>
                <a href="{{ route('admin.reports.print', ['type' => 'tickets']) }}?start_date={{ $startDate }}&end_date={{ $endDate }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                    📄 Print View
                </a>
            </div>
        </div>

        <!-- Date Filter -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8 no-print">
            <form method="GET" class="flex gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    Filter
                </button>
            </form>
        </div>

        <!-- Status Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Pending</span>
                    <span class="text-yellow-600">⏳</span>
                </div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($statusSummary['pending']) }}</div>
                <div class="text-sm text-gray-500">{{ $totalTickets > 0 ? round(($statusSummary['pending'] / $totalTickets) * 100, 1) : 0 }}%</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Verified</span>
                    <span class="text-green-600">✅</span>
                </div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($statusSummary['verified']) }}</div>
                <div class="text-sm text-gray-500">{{ $totalTickets > 0 ? round(($statusSummary['verified'] / $totalTickets) * 100, 1) : 0 }}%</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Rejected</span>
                    <span class="text-red-600">❌</span>
                </div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($statusSummary['rejected']) }}</div>
                <div class="text-sm text-gray-500">{{ $totalTickets > 0 ? round(($statusSummary['rejected'] / $totalTickets) * 100, 1) : 0 }}%</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Used</span>
                    <span class="text-blue-600">🎟️</span>
                </div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($statusSummary['used']) }}</div>
                <div class="text-sm text-gray-500">{{ $totalTickets > 0 ? round(($statusSummary['used'] / $totalTickets) * 100, 1) : 0 }}%</div>
            </div>
        </div>
    </div>
</body>
</html>