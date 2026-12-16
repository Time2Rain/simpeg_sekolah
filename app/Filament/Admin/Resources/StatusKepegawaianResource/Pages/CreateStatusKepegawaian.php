<?php

namespace App\Filament\Admin\Resources\StatusKepegawaianResource\Pages;

use App\Filament\Admin\Resources\StatusKepegawaianResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStatusKepegawaian extends CreateRecord
{
    protected static string $resource = StatusKepegawaianResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Validasi NIP wajib untuk PNS/PPPK
        $pegawai = \App\Models\Pegawai::find($data['pegawai_id']);
        if (in_array($data['jenis_status'], ['PNS', 'PPPK']) && empty($pegawai->nip)) {
            $this->halt();
            \Filament\Notifications\Notification::make()
                ->danger()
                ->title('NIP Wajib')
                ->body('NIP wajib diisi untuk status PNS/PPPK. Silakan lengkapi data pegawai terlebih dahulu.')
                ->send();
            return $data;
        }

        return $data;
    }
}
