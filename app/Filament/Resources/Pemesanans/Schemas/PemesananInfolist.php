<?php

namespace App\Filament\Resources\Pemesanans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PemesananInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kode_booking')
                    ->label('Kode Booking')
                    ->size('lg')
                    ->weight('bold')
                    ->copyable()
                    ->copyMessage('Kode booking disalin!'),

                TextEntry::make('user.name')
                    ->label('User')
                    ->icon('heroicon-o-user'),

                TextEntry::make('event.nama_event')
                    ->label('Event')
                    ->icon('heroicon-o-calendar'),

                TextEntry::make('kategoriTiket.nama_kategori')
                    ->label('Kategori Tiket')
                    ->icon('heroicon-o-tag'),

                TextEntry::make('jumlah_tiket')
                    ->label('Jumlah Tiket')
                    ->numeric()
                    ->icon('heroicon-o-ticket'),

                TextEntry::make('total_harga')
                    ->label('Total Harga')
                    ->money('IDR')
                    ->numeric()
                    ->icon('heroicon-o-currency-dollar'),

                TextEntry::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                TextEntry::make('metode_pembayaran')
                    ->label('Metode Pembayaran')
                    ->icon('heroicon-o-credit-card'),

                TextEntry::make('tanggal_pesan')
                    ->label('Tanggal Pesan')
                    ->dateTime('d F Y H:i')
                    ->icon('heroicon-o-clock'),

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

