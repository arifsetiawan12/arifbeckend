<?php

namespace App\Filament\Resources\Pemesanans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PemesananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->columnSpan(1),

                Select::make('event_id')
                    ->label('Event')
                    ->relationship('event', 'nama_event')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->columnSpan(1),

                Select::make('kategori_tiket_id')
                    ->label('Kategori Tiket')
                    ->relationship('kategoriTiket', 'nama_kategori', modifyQueryUsing: fn ($query, $get) => 
                        $query->when($get('event_id'), fn ($query, $eventId) => 
                            $query->where('event_id', $eventId)
                        )
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->columnSpan(1),

                TextInput::make('kode_booking')
                    ->label('Kode Booking')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->columnSpan(1),

                TextInput::make('jumlah_tiket')
                    ->label('Jumlah Tiket')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->columnSpan(1),

                TextInput::make('total_harga')
                    ->label('Total Harga')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0)
                    ->columnSpan(1),

                Select::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required()
                    ->columnSpan(1),

                TextInput::make('metode_pembayaran')
                    ->label('Metode Pembayaran')
                    ->maxLength(255)
                    ->columnSpan(1),

                DateTimePicker::make('tanggal_pesan')
                    ->label('Tanggal Pesan')
                    ->required()
                    ->default(now())
                    ->native(false)
                    ->displayFormat('d/m/Y H:i')
                    ->columnSpanFull(),
            ]);
    }
}

