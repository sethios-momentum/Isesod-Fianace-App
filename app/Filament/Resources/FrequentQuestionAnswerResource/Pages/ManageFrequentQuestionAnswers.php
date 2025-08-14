<?php

namespace App\Filament\Resources\FrequentQuestionAnswerResource\Pages;

use App\Filament\Resources\FrequentQuestionAnswerResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageFrequentQuestionAnswers extends ManageRecords
{
    protected static string $resource = FrequentQuestionAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
