<?php

namespace App\Filament\Resources\Tikets\Widgets;

use App\Models\Tiket;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class TiketStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Total tiket
        $totalTiket = Tiket::count();
        
        // Tiket yang sudah digunakan (scanned)
        $tiketTerpakai = Tiket::where('status_tiket', 'used')->count();
        
        // Tiket yang belum digunakan
        $tiketBelumTerpakai = Tiket::where('status_tiket', 'active')->count();
        
        // Tiket yang dibatalkan
        $tiketDibatalkan = Tiket::where('status_tiket', 'cancelled')->count();
        
        // Persentase penggunaan
        $persentasePenggunaan = $totalTiket > 0 
            ? round(($tiketTerpakai / $totalTiket) * 100, 1) 
            : 0;

        return [
            Stat::make('Total Tiket', $totalTiket)
                ->description('Semua tiket yang terdaftar')
                ->descriptionIcon('heroicon-o-ticket')
                ->color('primary')
                ->chart([7, 12, 15, 18, 22, 25, $totalTiket]),
            
            Stat::make('Tiket Terpakai', $tiketTerpakai)
                ->description($persentasePenggunaan . '% dari total tiket')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success')
                ->chart([3, 7, 10, 12, 15, 18, $tiketTerpakai]),
            
            Stat::make('Tiket Aktif', $tiketBelumTerpakai)
                ->description('Belum digunakan')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning')
                ->chart([10, 9, 8, 7, 6, 5, $tiketBelumTerpakai]),
            
            Stat::make('Tiket Dibatalkan', $tiketDibatalkan)
                ->description('Tiket yang dibatalkan')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger')
                ->chart([0, 1, 1, 2, 2, 3, $tiketDibatalkan]),
        ];
    }
}
