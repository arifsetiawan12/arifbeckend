<?php

namespace App\Filament\Resources\Tikets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TiketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_tiket')
                    ->label('Kode Tiket')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable()
                    ->copyMessage('Kode tiket disalin!'),

                TextColumn::make('pemesanan.kode_booking')
                    ->label('Kode Booking')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pemesanan.event.nama_event')
                    ->label('Event')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->pemesanan->event->nama_event ?? ''),

                TextColumn::make('pemesanan.user.name')
                    ->label('Pemilik')
                    ->searchable()
                    ->sortable(),

                ImageColumn::make('bukti_transfer')
                    ->label('Bukti Transfer')
                    ->disk('public')
                    ->height(40)
                    ->width(40)
                    ->defaultImageUrl(url('/images/no-image.png'))
                    ->toggleable(),

                TextColumn::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'verified' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('status_tiket')
                    ->label('Status Tiket')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending_payment' => 'gray',
                        'paid' => 'info',
                        'verified' => 'success',
                        'rejected' => 'danger',
                        'used' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('tanggal_upload_bukti')
                    ->label('Tgl Upload')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('tanggal_verifikasi')
                    ->label('Tgl Verifikasi')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('verifier.name')
                    ->label('Diverifikasi Oleh')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                    ]),

                SelectFilter::make('status_tiket')
                    ->label('Status Tiket')
                    ->options([
                        'pending_payment' => 'Pending Payment',
                        'paid' => 'Paid',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                        'used' => 'Used',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('pemesanan.event_id')
                    ->label('Event')
                    ->relationship('pemesanan.event', 'nama_event')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('pemesanan.user_id')
                    ->label('Pemilik')
                    ->relationship('pemesanan.user', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}

