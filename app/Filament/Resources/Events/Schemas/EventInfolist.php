<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('foto_banner')
                    ->label('Foto Banner')
                    ->disk('public')
                    ->height(300)
                    ->columnSpanFull(),

                TextEntry::make('nama_event')
                    ->label('Nama Event')
                    ->size('lg')
                    ->weight('bold')
                    ->columnSpanFull(),

                TextEntry::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpanFull(),

                TextEntry::make('tanggal_event')
                    ->label('Tanggal Event')
                    ->date('d F Y')
                    ->icon('heroicon-o-calendar'),

                TextEntry::make('waktu_mulai')
                    ->label('Waktu Mulai')
                    ->time('H:i')
                    ->icon('heroicon-o-clock'),

                TextEntry::make('waktu_selesai')
                    ->label('Waktu Selesai')
                    ->time('H:i')
                    ->icon('heroicon-o-clock'),

                TextEntry::make('lokasi')
                    ->label('Lokasi')
                    ->icon('heroicon-o-map-pin'),

                TextEntry::make('kapasitas')
                    ->label('Kapasitas')
                    ->numeric(),

                TextEntry::make('harga_tiket')
                    ->label('Harga Tiket (Default)')
                    ->money('IDR')
                    ->numeric(),

                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'success',
                        'closed' => 'warning',
                        'cancelled' => 'danger',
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

