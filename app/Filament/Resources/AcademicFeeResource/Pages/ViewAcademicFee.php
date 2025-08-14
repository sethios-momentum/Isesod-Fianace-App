<?php

namespace App\Filament\Resources\AcademicFeeResource\Pages;

use App\Filament\Resources\AcademicFeeResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAcademicFee extends ViewRecord
{
    protected static string $resource = AcademicFeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
