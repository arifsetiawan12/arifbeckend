<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('foto_profil')
                    ->label('Foto Profil')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-avatar.png'))
                    ->columnSpanFull(),

                TextEntry::make('name')
                    ->label('Nama'),

                TextEntry::make('email')
                    ->label('Email')
                    ->icon('heroicon-o-envelope'),

                TextEntry::make('no_telepon')
                    ->label('No. Telepon')
                    ->icon('heroicon-o-phone'),

                TextEntry::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'organizer' => 'warning',
                        'customer' => 'success',
                        default => 'gray',
                    }),

                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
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

