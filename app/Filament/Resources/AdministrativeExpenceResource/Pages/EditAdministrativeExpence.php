<?php

namespace App\Filament\Resources\AdministrativeExpenceResource\Pages;

use App\Filament\Resources\AdministrativeExpenceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdministrativeExpence extends EditRecord
{
    protected static string $resource = AdministrativeExpenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
