<?php

namespace App\Filament\Admin\Resources\JenisDokumenResource\Pages;

use App\Filament\Admin\Resources\JenisDokumenResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisDokumens extends ListRecords
{
    protected static string $resource = JenisDokumenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
