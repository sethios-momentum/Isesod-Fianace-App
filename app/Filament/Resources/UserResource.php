<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    // Configuration de la navigation
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $activeNavigationIcon = 'heroicon-s-users';
    protected static ?string $navigationLabel = 'Gestion des utilisateurs';
    protected static ?string $modelLabel = 'utilisateur';
    protected static ?string $pluralModelLabel = 'utilisateurs';
    protected static ?string $navigationGroup = "Paramètres";
    protected static ?int $navigationSort = 1;

    // Badge de navigation
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 100 ? 'warning' : 'primary';
    }

    protected static ?string $navigationBadgeTooltip = 'Nombre total d\'utilisateurs';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informations de base')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Photo de profil')
                            ->image()
                            ->avatar()
                            ->directory('users/avatars')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('name')
                            ->label("Nom complet")
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                    ])->columns(2),

                Section::make('Sécurité et rôle')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->required()
                            ->confirmed()
                            ->revealable()
                            ->minLength(8)
                            ->maxLength(255)
                            ->dehydrated(fn ($state) => filled($state))
                            ->hiddenOn('edit'),

                        Forms\Components\TextInput::make('password_confirmation')
                            ->password()
                            ->required()
                            ->revealable()
                            ->minLength(8)
                            ->maxLength(255)
                            ->same('password')
                            ->hiddenOn('edit'),

                        Select::make('role')
                            ->options([
                                'admin' => 'Administrateur',
                                'teacher' => 'Enseignant',
                                'student' => 'Étudiant',
                                'staff' => 'Personnel',
                            ])
                            ->required()
                            ->label('Rôle'),

                        Forms\Components\DateTimePicker::make('email_verified_at')
                            ->label('Email vérifié le')
                            ->displayFormat('d/m/Y H:i'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name='.urlencode($record->name)),

                Tables\Columns\TextColumn::make('name')
                    ->label("Nom")
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Rôle')
                    ->colors([
                        'danger' => 'admin',
                        'success' => 'teacher',
                        'primary' => 'student',
                        'warning' => 'staff',
                    ])
                    ->formatStateUsing(fn (string $state): string =>
                        match ($state) {
                            'admin' => 'Admin',
                            'teacher' => 'Enseignant',
                            'student' => 'Étudiant',
                            'staff' => 'Personnel',
                            default => $state,
                        }),

                Tables\Columns\IconColumn::make('email_verified_at')
                    ->label('Vérifié')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('Rôle')
                    ->options([
                        'admin' => 'Administrateur',
                        'teacher' => 'Enseignant',
                        'student' => 'Étudiant',
                        'staff' => 'Personnel',
                    ]),

                Tables\Filters\Filter::make('verified')
                    ->label('Email vérifié')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('email_verified_at')),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('')
                        ->color('gray'),
                    Tables\Actions\EditAction::make()
                        ->label('')
                        ->color('primary'),
                    Tables\Actions\DeleteAction::make()
                        ->label(''),
                ])->icon('heroicon-m-ellipsis-vertical')
                 ->tooltip('Actions'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Supprimer la sélection'),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Ajouter un utilisateur'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
           // RelationManagers\PermissionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
           // 'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
