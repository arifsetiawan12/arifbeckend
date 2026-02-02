<?php

namespace App\Filament\Resources\Tikets\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TiketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kode_tiket')
                    ->label('Kode Tiket')
                    ->size('lg')
                    ->weight('bold')
                    ->copyable()
                    ->copyMessage('Kode tiket disalin!'),

                TextEntry::make('pemesanan.kode_booking')
                    ->label('Kode Booking')
                    ->icon('heroicon-o-shopping-cart'),

                TextEntry::make('pemesanan.event.nama_event')
                    ->label('Event')
                    ->icon('heroicon-o-calendar'),

                TextEntry::make('pemesanan.user.name')
                    ->label('Pemilik Tiket')
                    ->icon('heroicon-o-user'),

                TextEntry::make('status_tiket')
                    ->label('Status Tiket')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'used' => 'warning',
                        'expired' => 'danger',
                        default => 'gray',
                    }),

                TextEntry::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->since(),

                TextEntry::make('updated_at')
                    ->label('Diupdate Pada')
                    ->dateTime()
                    ->since(),
            ])
            ->columns(2);
    }
}

