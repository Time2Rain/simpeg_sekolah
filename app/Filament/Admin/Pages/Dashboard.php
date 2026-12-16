<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        $user = auth()->user();
        
        // Admin widgets - untuk admin, kepala sekolah, admin kepegawaian
        if ($user->hasAnyRole(['super_admin', 'admin_kepegawaian', 'kepala_sekolah'])) {
            return [
                \App\Filament\Admin\Widgets\DokumenMenungguWidget::class,
                \App\Filament\Admin\Widgets\PegawaiAkanPensiunWidget::class,
                \App\Filament\Admin\Widgets\KontrakAkanBerakhirWidget::class,
            ];
        }
        
        // Guru widgets - personal info
        if ($user->hasRole('guru')) {
            return [
                \App\Filament\Admin\Widgets\ProfilPegawaiWidget::class,
            ];
        }
        
        return [];
    }
    
    public function getColumns(): int | array
    {
        // Guru: 1 column (full width), Admin: 2 columns
        return auth()->user()->hasRole('guru') ? 1 : 2;
    }
}
