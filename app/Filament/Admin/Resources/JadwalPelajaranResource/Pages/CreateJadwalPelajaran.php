<?php

namespace App\Filament\Admin\Resources\JadwalPelajaranResource\Pages;

use App\Filament\Admin\Resources\JadwalPelajaranResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJadwalPelajaran extends CreateRecord
{
    protected static string $resource = JadwalPelajaranResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        
        if ($data['status_publikasi'] === 'terbit') {
            $data['diterbitkan_pada'] = now();
        }
        
        return $data;
    }
}
