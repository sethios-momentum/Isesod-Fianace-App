<?php

namespace App\Filament\Resources\CicursalleResource\Pages;

use App\Filament\Resources\CicursalleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCicursalles extends ListRecords
{
    protected static string $resource = CicursalleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
