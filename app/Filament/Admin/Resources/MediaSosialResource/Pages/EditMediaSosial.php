<?php

namespace App\Filament\Admin\Resources\MediaSosialResource\Pages;

use App\Filament\Admin\Resources\MediaSosialResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMediaSosial extends EditRecord
{
    protected static string $resource = MediaSosialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
