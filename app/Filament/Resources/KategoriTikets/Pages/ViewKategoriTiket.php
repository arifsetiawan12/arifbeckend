<?php

namespace App\Filament\Resources\KategoriTikets\Pages;

use App\Filament\Resources\KategoriTikets\KategoriTiketResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKategoriTiket extends ViewRecord
{
    protected static string $resource = KategoriTiketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

