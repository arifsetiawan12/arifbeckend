<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class ReportsPage extends Page
{
    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-chart-bar';
    }
    
    public static function getNavigationLabel(): string
    {
        return 'Laporan';
    }
    
    public function getTitle(): string
    {
        return 'Laporan Sistem';
    }
    
    public static function getNavigationSort(): ?int
    {
        return 7;
    }

    public function getView(): string
    {
        return 'filament.pages.reports-page';
    }

    public function mount(): void
    {
        // Redirect to the actual reports page
        $this->redirect('/admin/reports');
    }
}