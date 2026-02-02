<?php

namespace App\Filament\Resources\KategoriTikets\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class KategoriTiketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('event.nama_event')
                    ->label('Event')
                    ->icon('heroicon-o-calendar'),

                TextEntry::make('nama_kategori')
                    ->label('Nama Kategori')
                    ->size('lg')
                    ->weight('bold'),

                TextEntry::make('harga')
                    ->label('Harga')
                    ->money('IDR')
                    ->numeric()
                    ->icon('heroicon-o-currency-dollar'),

                TextEntry::make('kuota')
                    ->label('Kuota')
                    ->numeric()
                    ->icon('heroicon-o-users'),

                TextEntry::make('benefit')
                    ->label('Benefit')
                    ->columnSpanFull(),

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

