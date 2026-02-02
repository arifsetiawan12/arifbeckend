<?php

namespace App\Filament\Resources\Tikets;

use App\Filament\Resources\Tikets\Pages\EditTiket;
use App\Filament\Resources\Tikets\Pages\ListTikets;
use App\Filament\Resources\Tikets\Pages\ViewTiket;
use App\Filament\Resources\Tikets\Schemas\TiketForm;
use App\Filament\Resources\Tikets\Schemas\TiketInfolist;
use App\Filament\Resources\Tikets\Tables\TiketsTable;
use App\Models\Tiket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TiketResource extends Resource
{
    protected static ?string $model = Tiket::class;

    protected static ?string $navigationLabel = 'Tikets';

    protected static ?string $modelLabel = 'Tiket';

    protected static ?string $pluralModelLabel = 'Tikets';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return TiketForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TiketInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TiketsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTikets::route('/'),
            'view' => ViewTiket::route('/{record}'),
            'edit' => EditTiket::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Tiket hanya dibuat otomatis saat konfirmasi pembayaran
    }
}

