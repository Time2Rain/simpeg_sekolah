<?php

namespace App\Filament\Admin\Resources\GaleriResource\Pages;

use App\Filament\Admin\Resources\GaleriResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGaleri extends CreateRecord
{
    protected static string $resource = GaleriResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        
        // Validasi: jika memuat siswa, paksa visibilitas = hanya_guru
        if ($data['memuat_siswa']) {
            $data['visibilitas'] = 'hanya_guru';
        }
        
        if ($data['status_publikasi'] === 'terbit') {
            $data['diterbitkan_pada'] = now();
            $data['diverifikasi_oleh'] = auth()->id();
        }
        
        return $data;
    }
}
