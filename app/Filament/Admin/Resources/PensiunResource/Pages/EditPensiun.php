<?php

namespace App\Filament\Admin\Resources\PensiunResource\Pages;

use App\Filament\Admin\Resources\PensiunResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPensiun extends EditRecord
{
    protected static string $resource = PensiunResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->visible(fn ($record) => $record->status === 'draft'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Pensiun berhasil diperbarui';
    }
}
