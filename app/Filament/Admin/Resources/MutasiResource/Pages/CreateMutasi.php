<?php

namespace App\Filament\Admin\Resources\MutasiResource\Pages;

use App\Filament\Admin\Resources\MutasiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMutasi extends CreateRecord
{
    protected static string $resource = MutasiResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['status'] = 'draft';
        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Mutasi berhasil dibuat';
    }
}
