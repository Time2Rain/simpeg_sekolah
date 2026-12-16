<?php

namespace App\Filament\Admin\Resources\JadwalPelajaranResource\Pages;

use App\Filament\Admin\Resources\JadwalPelajaranResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewJadwalPelajaran extends ViewRecord
{
    protected static string $resource = JadwalPelajaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
