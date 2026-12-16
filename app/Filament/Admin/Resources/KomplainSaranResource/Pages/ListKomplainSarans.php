<?php

namespace App\Filament\Admin\Resources\KomplainSaranResource\Pages;

use App\Filament\Admin\Resources\KomplainSaranResource;
use Filament\Resources\Pages\ListRecords;

class ListKomplainSarans extends ListRecords
{
    protected static string $resource = KomplainSaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make(),
        ];
    }
}
