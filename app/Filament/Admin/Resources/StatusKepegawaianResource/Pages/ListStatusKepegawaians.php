<?php

namespace App\Filament\Admin\Resources\StatusKepegawaianResource\Pages;

use App\Filament\Admin\Resources\StatusKepegawaianResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStatusKepegawaians extends ListRecords
{
    protected static string $resource = StatusKepegawaianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
