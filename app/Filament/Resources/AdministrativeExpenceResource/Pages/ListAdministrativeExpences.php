<?php

namespace App\Filament\Resources\AdministrativeExpenceResource\Pages;

use App\Filament\Resources\AdministrativeExpenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdministrativeExpences extends ListRecords
{
    protected static string $resource = AdministrativeExpenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
