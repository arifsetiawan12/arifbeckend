<?php

namespace App\Filament\Resources\Tikets\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TiketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Informasi Readonly - Tiket dibuat otomatis saat pemesanan
                Select::make('pemesanan_id')
                    ->label('Pemesanan')
                    ->relationship('pemesanan', 'kode_booking')
                    ->disabled()
                    ->dehydrated()
                    ->columnSpanFull(),

                TextInput::make('kode_tiket')
                    ->label('Kode Tiket')
                    ->disabled()
                    ->dehydrated()
                    ->helperText('Kode tiket di-generate otomatis saat tiket dibuat')
                    ->columnSpan(1),

                // Payment Proof Section
                FileUpload::make('bukti_transfer')
                    ->label('Bukti Transfer')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        null,
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->directory('uploads/bukti-transfer')
                    ->visibility('public')
                    ->maxSize(5120)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->helperText('Upload bukti transfer pembayaran (max 5MB)')
                    ->columnSpan(1),

                Select::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                    ])
                    ->required()
                    ->helperText('Status verifikasi pembayaran')
                    ->columnSpan(1),

                Select::make('status_tiket')
                    ->label('Status Tiket')
                    ->options([
                        'pending_payment' => 'Pending Payment',
                        'paid' => 'Paid',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                        'used' => 'Used',
                        'cancelled' => 'Cancelled',
                    ])
                    ->required()
                    ->helperText('Status tiket saat ini')
                    ->columnSpan(1),

                Textarea::make('catatan_admin')
                    ->label('Catatan Admin')
                    ->rows(3)
                    ->helperText('Catatan untuk customer (opsional)')
                    ->columnSpanFull(),

                DateTimePicker::make('tanggal_upload_bukti')
                    ->label('Tanggal Upload Bukti')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i')
                    ->disabled()
                    ->dehydrated()
                    ->helperText('Waktu customer upload bukti transfer')
                    ->columnSpan(1),

                DateTimePicker::make('tanggal_verifikasi')
                    ->label('Tanggal Verifikasi')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i')
                    ->helperText('Waktu admin verifikasi pembayaran')
                    ->columnSpan(1),

                Select::make('verified_by')
                    ->label('Diverifikasi Oleh')
                    ->relationship('verifier', 'name')
                    ->searchable()
                    ->preload()
                    ->helperText('Admin yang melakukan verifikasi')
                    ->columnSpanFull(),
            ]);
    }
}

