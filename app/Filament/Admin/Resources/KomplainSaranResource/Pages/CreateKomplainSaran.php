<?php

namespace App\Filament\Admin\Resources\KomplainSaranResource\Pages;

use App\Filament\Admin\Resources\KomplainSaranResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKomplainSaran extends CreateRecord
{
    protected static string $resource = KomplainSaranResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';
        
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
