<?php

namespace App\Filament\Admin\Resources\KomplainSaranResource\Pages;

use App\Filament\Admin\Resources\KomplainSaranResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKomplainSaran extends EditRecord
{
    protected static string $resource = KomplainSaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Jika admin mengisi tanggapan, update ditanggapi_oleh dan ditanggapi_pada
        if (auth()->user()->hasAnyRole(['super_admin', 'admin_kepegawaian'])) {
            if (!empty($data['tanggapan']) && empty($this->record->tanggapan)) {
                $data['ditanggapi_oleh'] = auth()->id();
                $data['ditanggapi_pada'] = now();
            }
        }
        
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
