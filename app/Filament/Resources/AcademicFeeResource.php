<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcademicFeeResource\Pages;
use App\Filament\Resources\AcademicFeeResource\RelationManagers;
use App\Models\AcademicFee;
use App\Models\Filiere;
use App\Models\Promotion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AcademicFeeResource extends Resource
{
    protected static ?string $model = AcademicFee::class;

     protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Frais Budgétaires';

    protected static ?string $modelLabel = 'Frais Budgétaires';

    protected static ?string $pluralModelLabel = 'Frais Budgétaires';

    protected static ?string $navigationGroup = 'Gestion financière';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de base')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nom des frais'),
                        Forms\Components\TextInput::make('code')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->label('Code unique'),
                        Forms\Components\Textarea::make('description')
                            ->columnSpanFull()
                            ->label('Description'),
                    ])->columns(2),

                Forms\Components\Section::make('Détails financiers')
                    ->schema([
                        Forms\Components\TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Montant'),
                        Forms\Components\Select::make('frequency')
                            ->required()
                            ->options([
                                'unique' => 'Paiement unique',
                                'semestriel' => 'Semestriel',
                                'annuel' => 'Annuel',
                                'mensuel' => 'Mensuel',
                            ])
                            ->label('Fréquence de paiement'),
                        Forms\Components\DatePicker::make('deadline')
                            ->required()
                            ->label('Date limite de paiement'),
                        Forms\Components\Toggle::make('is_active')
                            ->required()
                            ->label('Actif')
                            ->default(true),
                    ])->columns(2),

                Forms\Components\Section::make('Association')
                    ->schema([
                        Forms\Components\Select::make('filiere_id')
                            ->required()
                            ->label('Departement')
                            ->options(
                                Filiere::query()
                                    ->whereNotNull('name') // ou le champ correct
                                    ->pluck('name', 'id')
                                    ->toArray()
                            )
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('promotion_id')
                            ->required()
                            ->label('Annee budgétaire')
                            ->options(
                                Promotion::query()
                                    ->whereNotNull('year') // ou le champ correct
                                    ->pluck('year', 'id')
                                    ->toArray()
                            )
                            ->searchable()
                            ->preload(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->sortable()
                    ->label('Code'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nom'),
                Tables\Columns\TextColumn::make('amount')
                    ->numeric()
                    ->sortable()
                    ->money('XOF')
                    ->label('Montant'),
                Tables\Columns\TextColumn::make('filiere.name')
                    ->sortable()
                    ->label('Departement'),
                Tables\Columns\TextColumn::make('promotion.year')
                    ->sortable()
                    ->label('Annee budgétaire'),
                Tables\Columns\TextColumn::make('frequency')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unique' => 'info',
                        'mensuel' => 'primary',
                        'semestriel' => 'warning',
                        'annuel' => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'unique' => 'Unique',
                        'mensuel' => 'Mensuel',
                        'semestriel' => 'Semestriel',
                        'annuel' => 'Annuel',
                    })
                    ->label('Fréquence'),
                Tables\Columns\TextColumn::make('deadline')
                    ->date()
                    ->sortable()
                    ->label('Échéance')
                    ->color(fn ($record) => $record->deadline < now() ? 'danger' : 'success'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('filiere_id')
                    ->label('Filière')
                    ->options(
                        Filiere::query()
                            ->whereNotNull('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable(),
                Tables\Filters\SelectFilter::make('promotion_id')
                    ->label('Promotion')
                    ->options(
                        Promotion::query()
                            ->whereNotNull('year')
                            ->pluck('year', 'id')
                    )
                    ->searchable(),
                Tables\Filters\SelectFilter::make('frequency')
                    ->label('Fréquence')
                    ->options([
                        'unique' => 'Unique',
                        'mensuel' => 'Mensuel',
                        'semestriel' => 'Semestriel',
                        'annuel' => 'Annuel',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Statut actif'),
                Tables\Filters\Filter::make('deadline_passed')
                    ->label('Échéance dépassée')
                    ->query(fn (Builder $query): Builder => $query->where('deadline', '<', now())),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activer la sélection')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->update(['is_active' => true])),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Désactiver la sélection')
                        ->icon('heroicon-o-x-circle')
                        ->action(fn ($records) => $records->each->update(['is_active' => false])),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->defaultSort('deadline', 'asc');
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
            'index' => Pages\ListAcademicFees::route('/'),
            'create' => Pages\CreateAcademicFee::route('/create'),
            'view' => Pages\ViewAcademicFee::route('/{record}'),
            'edit' => Pages\EditAcademicFee::route('/{record}/edit'),
        ];
    }
}
