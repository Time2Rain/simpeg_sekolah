<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['email_verified_at'] = now();
        
        // Set is_active default jika tidak ada
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }
        
        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'User berhasil dibuat';
    }
}
