<x-filament-panels::page>
    <div class="text-center py-8">
        <div class="text-6xl mb-4">📊</div>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Sistem Laporan</h2>
        <p class="text-gray-600 mb-6">Anda akan diarahkan ke halaman laporan...</p>
        
        <div class="flex justify-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>
    </div>

    <script>
        // Redirect to reports page after a short delay
        setTimeout(function() {
            window.location.href = '/admin/reports';
        }, 1000);
    </script>
</x-filament-panels::page>