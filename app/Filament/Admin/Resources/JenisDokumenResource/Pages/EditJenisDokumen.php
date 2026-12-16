<?php

namespace App\Filament\Admin\Resources\JenisDokumenResource\Pages;

use App\Filament\Admin\Resources\JenisDokumenResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJenisDokumen extends EditRecord
{
    protected static string $resource = JenisDokumenResource::class;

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
