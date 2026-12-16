<?php

namespace App\Filament\Admin\Resources\MediaSosialResource\Pages;

use App\Filament\Admin\Resources\MediaSosialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMediaSosial extends CreateRecord
{
    protected static string $resource = MediaSosialResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
