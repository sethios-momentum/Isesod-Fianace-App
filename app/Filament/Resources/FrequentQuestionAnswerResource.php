<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FrequentQuestionAnswerResource\Pages;
use App\Filament\Resources\FrequentQuestionAnswerResource\RelationManagers;
use App\Models\FrequentQuestionAnswer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FrequentQuestionAnswerResource extends Resource
{
    protected static ?string $model = FrequentQuestionAnswer::class;

    protected static ?string $navigationIcon = 'heroicon-s-question-mark-circle';
    protected static ?string $activenavigationIcon = 'heroicon-s-question-mark-circle';
    protected static ?string $navigationGroup = "Showcase";

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('subject')
                    ->required(),
                Forms\Components\TextInput::make('slug')
                    ->required(),
                Forms\Components\TextInput::make('question')
                    ->required(),
                Forms\Components\TextInput::make('answer')
                    ->required(),
                Forms\Components\Toggle::make('statut')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\TextColumn::make('question')
                    ->searchable(),
                Tables\Columns\TextColumn::make('answer')
                    ->searchable(),
                Tables\Columns\IconColumn::make('statut')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageFrequentQuestionAnswers::route('/'),
        ];
    }
}
