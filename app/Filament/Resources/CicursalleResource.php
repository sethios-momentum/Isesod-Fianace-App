<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CicursalleResource\Pages;
use App\Filament\Resources\CicursalleResource\RelationManagers;
use App\Models\Cicursalle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CicursalleResource extends Resource
{
    protected static ?string $model = Cicursalle::class;

    protected static ?string $navigationIcon = 'heroicon-s-academic-cap';
    protected static ?string $activenavigationIcon = 'heroicon-o-academic-cap';
    #navigation badge navigation
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
        public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 100 ? 'warning' : 'primary';
    }
        protected static ?string $navigationBadgeTooltip = 'The number of Circursal';
     protected static ?string $navigationLabel = 'Academic Group/Univ';
     protected static ?string $navigationGroup = "Showcase";

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('long_name')
                    ->required(),
                Forms\Components\TextInput::make('abreviation')
                    ->required(),
                Forms\Components\TextInput::make('slug')
                    ->required(),
                Forms\Components\TextInput::make('thumbnail')
                    ->required(),
                Forms\Components\TextInput::make('logo')
                    ->required(),
                Forms\Components\TextInput::make('agreement_number'),
                Forms\Components\Textarea::make('about')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('type_circursalle')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('long_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('abreviation')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\TextColumn::make('thumbnail')
                    ->searchable(),
                Tables\Columns\TextColumn::make('logo')
                    ->searchable(),
                Tables\Columns\TextColumn::make('agreement_number')
                    ->searchable(),
                Tables\Columns\IconColumn::make('type_circursalle')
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
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCicursalles::route('/'),
            'create' => Pages\CreateCicursalle::route('/create'),
            'edit' => Pages\EditCicursalle::route('/{record}/edit'),
        ];
    }
}
