<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class EventFormSimple
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_event')
                    ->label('Nama Event')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                DatePicker::make('tanggal_event')
                    ->label('Tanggal Event')
                    ->required()
                    ->native(false)
                    ->displayFormat('d/m/Y')
                    ->columnSpan(1),

                TimePicker::make('waktu_mulai')
                    ->label('Waktu Mulai')
                    ->required()
                    ->seconds(false)
                    ->columnSpan(1),

                TimePicker::make('waktu_selesai')
                    ->label('Waktu Selesai')
                    ->required()
                    ->seconds(false)
                    ->columnSpan(1),

                TextInput::make('lokasi')
                    ->label('Lokasi')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(1),

                // Simple file upload without FilePond
                FileUpload::make('foto_banner')
                    ->label('Foto Banner Event')
                    ->disk('public')
                    ->directory('uploads/events')
                    ->maxSize(5120)
                    ->acceptedFileTypes(['image/jpeg', 'image/jpg', 'image/png'])
                    ->helperText('Ukuran maksimal 5MB. Format: JPG, PNG.')
                    ->columnSpanFull(),

                TextInput::make('kapasitas')
                    ->label('Kapasitas')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->columnSpan(1),

                TextInput::make('harga_tiket')
                    ->label('Harga Tiket (Default)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0)
                    ->columnSpan(1),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'open' => 'Open',
                        'closed' => 'Closed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('open')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}