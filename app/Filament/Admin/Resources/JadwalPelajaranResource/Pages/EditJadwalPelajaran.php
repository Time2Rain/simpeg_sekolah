<?php

namespace App\Filament\Admin\Resources\JadwalPelajaranResource\Pages;

use App\Filament\Admin\Resources\JadwalPelajaranResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJadwalPelajaran extends EditRecord
{
    protected static string $resource = JadwalPelajaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Set diterbitkan_pada saat status diubah ke terbit
        if ($data['status_publikasi'] === 'terbit' && $this->record->status_publikasi !== 'terbit') {
            $data['diterbitkan_pada'] = now();
        }
        
        return $data;
    }
}
