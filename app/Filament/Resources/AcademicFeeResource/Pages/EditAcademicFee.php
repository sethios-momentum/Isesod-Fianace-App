<?php

namespace App\Filament\Resources\AcademicFeeResource\Pages;

use App\Filament\Resources\AcademicFeeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAcademicFee extends EditRecord
{
    protected static string $resource = AcademicFeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
