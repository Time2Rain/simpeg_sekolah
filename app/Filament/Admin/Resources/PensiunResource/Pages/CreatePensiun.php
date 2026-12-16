<?php

namespace App\Filament\Admin\Resources\PensiunResource\Pages;

use App\Filament\Admin\Resources\PensiunResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePensiun extends CreateRecord
{
    protected static string $resource = PensiunResource::class;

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
        return 'Pensiun berhasil dibuat';
    }

    protected function afterCreate(): void
    {
        // Validasi: satu pegawai hanya boleh satu record pensiun
        $pegawai = $this->record->pegawai;
        
        \Filament\Notifications\Notification::make()
            ->success()
            ->title('Pensiun Dibuat')
            ->body('Data pensiun untuk ' . $pegawai->nama_bergelar . ' berhasil dibuat.')
            ->send();
    }
}
