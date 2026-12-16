<?php

namespace App\Filament\Admin\Resources\PensiunResource\Pages;

use App\Filament\Admin\Resources\PensiunResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPensiuns extends ListRecords
{
    protected static string $resource = PensiunResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
