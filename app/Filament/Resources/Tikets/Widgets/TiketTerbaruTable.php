<?php

namespace App\Filament\Resources\Tikets\Widgets;

use App\Models\Tiket;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TiketTerbaruTable extends BaseWidget
{
    protected static ?int $sort = 4;
    
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Tiket Terbaru')
            ->description('10 tiket yang baru dibuat')
            ->query(
                Tiket::query()
                    ->with(['pemesanan.event', 'pemesanan.user'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('kode_tiket')
                    ->label('Kode Tiket')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Kode tiket disalin!')
                    ->icon('heroicon-o-ticket')
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('pemesanan.event.nama_event')
                    ->label('Event')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(function (Tiket $record): string {
                        return $record->pemesanan->event->nama_event ?? '-';
                    }),
                
                Tables\Columns\TextColumn::make('pemesanan.user.name')
                    ->label('Pemesan')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('status_tiket')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'warning',
                        'used' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Aktif',
                        'used' => 'Terpakai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    }),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->since()
                    ->description(fn (Tiket $record): string => 
                        $record->created_at->format('d M Y, H:i')
                    ),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated(false);
    }
}
