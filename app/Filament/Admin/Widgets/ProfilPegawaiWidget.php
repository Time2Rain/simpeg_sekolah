<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Pegawai;
use Filament\Widgets\Widget;

class ProfilPegawaiWidget extends Widget
{
    protected string $view = 'filament.guru.widgets.profil-pegawai-widget';

    protected int | string | array $columnSpan = 'full';

    public function getPegawai(): ?Pegawai
    {
        return Pegawai::where('user_id', auth()->id())
            ->with(['statusSaatIni', 'riwayatPendidikanTerakhir'])
            ->first();
    }
}
