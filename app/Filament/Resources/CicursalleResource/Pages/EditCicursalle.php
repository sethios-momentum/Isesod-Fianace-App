<?php

namespace App\Filament\Resources\CicursalleResource\Pages;

use App\Filament\Resources\CicursalleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCicursalle extends EditRecord
{
    protected static string $resource = CicursalleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
