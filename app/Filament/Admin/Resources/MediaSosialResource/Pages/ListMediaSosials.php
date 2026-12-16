<?php

namespace App\Filament\Admin\Resources\MediaSosialResource\Pages;

use App\Filament\Admin\Resources\MediaSosialResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMediaSosials extends ListRecords
{
    protected static string $resource = MediaSosialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
