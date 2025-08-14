<?php

namespace App\Filament\Resources\AdministrativeExpenceResource\Pages;

use App\Filament\Resources\AdministrativeExpenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdministrativeExpence extends ViewRecord
{
    protected static string $resource = AdministrativeExpenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
