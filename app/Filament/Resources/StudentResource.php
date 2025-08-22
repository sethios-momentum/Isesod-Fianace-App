<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers\PaymentsRelationManager;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Agents';
    protected static ?string $modelLabel = 'Agent';
    protected static ?string $pluralModelLabel = 'Agents';
    protected static ?string $navigationGroup = 'Gestion des Agents';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations personnelles')
                    ->schema([
                        Forms\Components\TextInput::make('matricule')
                            ->required()
                            ->maxLength(255)
                            ->label('Matricule')
                            ->unique(ignoreRecord: true)
                            ->columnSpan(1),

                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->label('Utilisateur associé')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(1),
                    ])->columns(2),

                Forms\Components\Section::make('Informations académiques')
                    ->schema([
                        Forms\Components\Select::make('promotion_id')
                            ->relationship('promotion', 'year')
                            ->label('Année Bugétaire')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(1),

                        Forms\Components\Select::make('filiere_id')
                            ->relationship('filiere', 'name')
                            ->label('Departement')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(1),

                        Forms\Components\Select::make('niveau')
                            ->options([
                                '1' => 'priorite 1',
                                '2' => 'priorite 2',
                                '3' => 'priorite 3',
                                '4' => 'priorite 4',
                                '5' => 'priorite 5',
                            ])
                            ->required()
                            ->label('Niveau de l\'agent')
                            ->columnSpan(1),

                        Forms\Components\Select::make('status')
                            ->options([
                                'actif' => 'Actif',
                                'inactif' => 'Inactif',
                                'diplomé' => 'Licencié',
                                'abandon' => 'Retrait',
                            ])
                            ->required()
                            ->label('Statut De l\'agent')
                            ->columnSpan(1),

                        Forms\Components\DatePicker::make('date_inscription')
                            ->label('Date d\'engagement')
                            ->required()
                            ->default(now())
                            ->columnSpan(1),

                        Forms\Components\Select::make('nationalite')
                            ->options([
                                'CD' => 'Congolais',
                                'FR' => 'Français',
                                'BE' => 'Belge',
                                'RW' => 'Rwandais',
                                'OTH' => 'Autre',
                            ])
                            ->required()
                            ->label('Nationalité')
                            ->searchable()
                            ->columnSpan(1),
                    ])->columns(3),

                Forms\Components\Section::make('Documents')
                    ->schema([
                        Forms\Components\FileUpload::make('photo')
                            ->label('Photo d\'identité')
                            ->image()
                            ->directory('students/photos')
                            ->columnSpan(1),

                        Forms\Components\FileUpload::make('documents')
                            ->label('Documents Professionnels')
                            ->multiple()
                            ->directory('students/documents')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name='.urlencode($record->user->name ?? '')),

                Tables\Columns\TextColumn::make('matricule')
                    ->searchable()
                    ->label('Matricule')
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('filiere.name')
                    ->label('Departement')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('niveau')
                    ->label('Niveau')
                    ->formatStateUsing(fn (string $state): string => "Niveau {$state}")
                    ->badge()
                    ->color(fn (string $state): string =>
                        match ($state) {
                            '1' => 'gray',
                            '2' => 'primary',
                            '3' => 'success',
                            '4' => 'warning',
                            '5' => 'danger',
                            default => 'gray',
                        }),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string =>
                        match ($state) {
                            'actif' => 'success',
                            'inactif' => 'warning',
                            'diplomé' => 'info',
                            'abandon' => 'danger',
                            default => 'gray',
                        })
                    ->formatStateUsing(fn (string $state): string =>
                        match ($state) {
                            'actif' => 'Actif',
                            'inactif' => 'Inactif',
                            'diplomé' => '',
                            'abandon' => 'Abandon',
                            default => $state,
                        }),

                Tables\Columns\TextColumn::make('date_inscription')
                    ->label('Inscription')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('filiere_id')
                    ->label('Filière')
                    ->relationship('filiere', 'name'),

                Tables\Filters\SelectFilter::make('promotion_id')
                    ->label('Promotion')
                    ->relationship('promotion', 'year'),

                Tables\Filters\SelectFilter::make('niveau')
                    ->label('priorité')
                    ->options([
                        '1' => 'priorité 1',
                        '2' => 'priorité 2',
                        '3' => 'priorité 3',
                        '4' => 'priorité 4',
                        '5' => 'priorité 5',
                    ]),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'actif' => 'Actif',
                        'inactif' => 'Inactif',
                        'diplomé' => 'Licencié',
                        'abandon' => 'retrait',
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('Voir')
                        ->color('info'),
                    Tables\Actions\EditAction::make()
                        ->label('Modifier')
                        ->color('primary'),
                    Tables\Actions\DeleteAction::make()
                        ->label('Supprimer'),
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
                    ->label('Ajouter Agent'),
            ])
            ->defaultSort('date_inscription', 'desc')
            ->groups([
                Tables\Grouping\Group::make('filiere.name')
                    ->label('Departement')
                    ->collapsible(),
                Tables\Grouping\Group::make('niveau')
                    ->label('Niveau')
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //PaymentsRelationManager::class,
            // RelationManagers\GradesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'view' => Pages\ViewStudent::route('/{record}'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
