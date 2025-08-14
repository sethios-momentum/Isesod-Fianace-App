<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FiliereResource\Pages;
use App\Filament\Resources\FiliereResource\RelationManagers;
use App\Models\Filiere;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FiliereResource extends Resource
{
    protected static ?string $model = Filiere::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Filières';
    protected static ?string $modelLabel = 'filière';
    protected static ?string $pluralModelLabel = 'filières';
    protected static ?string $navigationGroup = 'Gestion académique';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de base')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->required()
                            ->maxLength(10)
                            ->label('Code filière')
                            ->unique(ignoreRecord: true)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nom de la filière')
                            ->columnSpan(2),
                    ])->columns(3),

                Forms\Components\Section::make('Détails académiques')
                    ->schema([
                        Forms\Components\TextInput::make('department')
                            ->required()
                            ->maxLength(255)
                            ->label('Département')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('duration')
                            ->required()
                            ->numeric()
                            ->label('Durée (années)')
                            ->minValue(1)
                            ->maxValue(5)
                            ->suffix('années')
                            ->columnSpan(1),

                        Forms\Components\Select::make('degree_level')
                            ->required()
                            ->options([
                                'bac+1' => 'BAC+1',
                                'bac+2' => 'BAC+2 (DEUG)',
                                'bac+3' => 'BAC+3 (Licence)',
                                'bac+4' => 'BAC+4 (Maîtrise)',
                                'bac+5' => 'BAC+5 (Master)',
                                'doctorat' => 'Doctorat',
                            ])
                            ->label('Niveau de diplôme')
                            ->columnSpan(1),

                        Forms\Components\Select::make('responsable_id')
                           // ->options(User::where('role', 'teacher')->pluck('name', 'id'))
                            ->searchable()
                            ->label('Responsable pédagogique')
                            ->columnSpan(1),
                    ])->columns(2),

                Forms\Components\Section::make('Description')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('')
                            ->columnSpanFull()
                            ->maxLength(500)
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->label('Code')
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nom')
                    ->sortable()
                    ->description(fn (Filiere $record) => $record->department),

                Tables\Columns\TextColumn::make('duration')
                    ->numeric()
                    ->sortable()
                    ->label('Durée')
                    ->suffix(' ans'),

                Tables\Columns\BadgeColumn::make('degree_level')
                    ->label('Niveau')
                    ->colors([
                        'primary' => 'bac+1',
                        'primary' => 'bac+2',
                        'success' => 'bac+3',
                        'warning' => 'bac+4',
                        'danger' => 'bac+5',
                        'info' => 'doctorat',
                    ])
                    ->formatStateUsing(fn (string $state): string =>
                        match ($state) {
                            'bac+1' => 'BAC+1',
                            'bac+2' => 'DEUG',
                            'bac+3' => 'Licence',
                            'bac+4' => 'Maîtrise',
                            'bac+5' => 'Master',
                            'doctorat' => 'Doctorat',
                            default => $state,
                        }),

                Tables\Columns\TextColumn::make('responsable.name')
                    ->label('Responsable')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('degree_level')
                    ->label('Niveau de diplôme')
                    ->options([
                        'bac+1' => 'BAC+1',
                        'bac+2' => 'BAC+2',
                        'bac+3' => 'BAC+3',
                        'bac+4' => 'BAC+4',
                        'bac+5' => 'BAC+5',
                        'doctorat' => 'Doctorat',
                    ]),

                Tables\Filters\SelectFilter::make('department')
                    ->label('Département')
                    ->options(
                        Filiere::query()
                            ->distinct('department')
                            ->pluck('department', 'department')
                    ),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('')
                        ->color('info'),
                    Tables\Actions\EditAction::make()
                        ->label('')
                        ->color('primary'),
                    Tables\Actions\DeleteAction::make()
                        ->label(''),
                ])->icon('heroicon-m-ellipsis-vertical'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Supprimer sélection'),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Ajouter une filière'),
            ])
            ->defaultSort('name')
            ->groups([
                Tables\Grouping\Group::make('degree_level')
                    ->label('Niveau de diplôme')
                    ->collapsible(),
                Tables\Grouping\Group::make('department')
                    ->label('Département')
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers\StudentsRelationManager::class,
            // RelationManagers\CoursesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFilieres::route('/'),
            'create' => Pages\CreateFiliere::route('/create'),
            'view' => Pages\ViewFiliere::route('/{record}'),
            'edit' => Pages\EditFiliere::route('/{record}/edit'),
        ];
    }
}
