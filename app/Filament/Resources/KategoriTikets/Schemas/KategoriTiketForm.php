<?php

namespace App\Filament\Resources\KategoriTikets\Schemas;

use App\Models\Event;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KategoriTiketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_id')
                    ->label('Event')
                    ->relationship('event', 'nama_event')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->columnSpanFull(),

                TextInput::make('nama_kategori')
                    ->label('Nama Kategori')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('harga')
                    ->label('Harga')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0)
                    ->columnSpan(1),

                TextInput::make('kuota')
                    ->label('Kuota')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->columnSpan(1),

                Textarea::make('benefit')
                    ->label('Benefit')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}

