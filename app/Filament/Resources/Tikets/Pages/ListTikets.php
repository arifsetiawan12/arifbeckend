<?php

namespace App\Filament\Resources\Tikets\Pages;

use App\Filament\Resources\Tikets\TiketResource;
use Filament\Resources\Pages\ListRecords;

class ListTikets extends ListRecords
{
    protected static string $resource = TiketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Tidak ada Create Action - Tiket hanya dibuat otomatis saat konfirmasi pembayaran
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            \App\Filament\Resources\Tikets\Widgets\TiketStatsOverview::class,
            \App\Filament\Resources\Tikets\Widgets\TiketTerbaruTable::class,
        ];
    }
}

