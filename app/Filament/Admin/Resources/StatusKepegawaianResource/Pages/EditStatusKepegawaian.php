<?php

namespace App\Filament\Admin\Resources\StatusKepegawaianResource\Pages;

use App\Filament\Admin\Resources\StatusKepegawaianResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStatusKepegawaian extends EditRecord
{
    protected static string $resource = StatusKepegawaianResource::class;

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
}
