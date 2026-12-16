<?php

namespace App\Filament\Guru\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-home';

    protected string $view = 'filament.guru.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Guru\Widgets\ProfilPegawaiWidget::class,
        ];
    }

    public function getColumns(): int | array
    {
        return 1;
    }
}
