<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdministrativeExpenceResource\Pages;
use App\Filament\Resources\AdministrativeExpenceResource\RelationManagers;
use App\Models\AdministrativeExpence;
use App\Models\Budget;
use App\Models\ExpenseCategory;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdministrativeExpenceResource extends Resource
{
    protected static ?string $model = AdministrativeExpence::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Dépenses Administratives';
    protected static ?string $modelLabel = 'dépense administrative';
    protected static ?string $pluralModelLabel = 'dépenses administratives';
    protected static ?string $navigationGroup = 'Gestion financière';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de base')
                    ->schema([
                        Forms\Components\TextInput::make('reference')
                            ->required()
                            ->maxLength(255)
                            ->label('Référence')
                            ->unique(ignoreRecord: true)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->label('Montant')
                            ->prefix('CDF')
                            ->columnSpan(1),

                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name')
                            ->label('Catégorie')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->label('Nom de la catégorie'),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->columnSpanFull(),
                            ])
                            ->columnSpan(1),

                        Forms\Components\Select::make('payment_method')
                            ->options([
                                'cash' => 'Espèces',
                                'bank_transfer' => 'Virement bancaire',
                                'check' => 'Chèque',
                                'mobile_money' => 'Mobile Money',
                            ])
                            ->required()
                            ->label('Méthode de paiement')
                            ->columnSpan(1),
                    ])->columns(2),

                Forms\Components\Section::make('Détails de la dépense')
                    ->schema([
                        Forms\Components\DatePicker::make('payment_date')
                            ->required()
                            ->label('Date de paiement')
                            ->default(now())
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('recipient')
                            ->required()
                            ->maxLength(255)
                            ->label('Bénéficiaire')
                            ->columnSpan(2),

                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'En attente',
                                'approved' => 'Approuvé',
                                'rejected' => 'Rejeté',
                                'paid' => 'Payé',
                            ])
                            ->required()
                            ->label('Statut')
                            ->columnSpan(1),

                        Forms\Components\Select::make('approved_by')
                           // ->relationship('approver', 'name')
                            ->label('Approuvé par')
                            ->searchable()
                            ->preload()
                            ->columnSpan(1),

                        Forms\Components\Select::make('budget_id')
                           // ->relationship('budget', 'reference')
                            ->label('Budget associé')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(1),
                    ])->columns(2),

                Forms\Components\Section::make('Documents et description')
                    ->schema([
                        Forms\Components\FileUpload::make('document_path')
                            ->label('Justificatif')
                            ->directory('expenses/documents')
                            ->downloadable()
                            ->openable()
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->label('Description')
                            ->columnSpanFull()
                            ->rows(3),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->searchable()
                    ->label('Référence')
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('amount')
                    ->numeric()
                    ->sortable()
                    ->label('Montant')
                    ->prefix('CDF ')
                    ->color('success'),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Catégorie')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('payment_method')
                    ->label('Méthode')
                    ->formatStateUsing(fn (string $state): string =>
                        match ($state) {
                            'cash' => 'Espèces',
                            'bank_transfer' => 'Virement',
                            'check' => 'Chèque',
                            'mobile_money' => 'Mobile',
                            default => $state,
                        })
                    ->colors([
                        'gray' => 'cash',
                        'info' => 'bank_transfer',
                        'warning' => 'check',
                        'success' => 'mobile_money',
                    ]),

                Tables\Columns\TextColumn::make('payment_date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('recipient')
                    ->label('Bénéficiaire')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                        'primary' => 'paid',
                    ])
                    ->formatStateUsing(fn (string $state): string =>
                        match ($state) {
                            'pending' => 'En attente',
                            'approved' => 'Approuvé',
                            'rejected' => 'Rejeté',
                            'paid' => 'Payé',
                            default => $state,
                        }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Catégorie')
                    ->relationship('category', 'name'),

                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Méthode de paiement')
                    ->options([
                        'cash' => 'Espèces',
                        'bank_transfer' => 'Virement bancaire',
                        'check' => 'Chèque',
                        'mobile_money' => 'Mobile Money',
                    ]),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'approved' => 'Approuvé',
                        'rejected' => 'Rejeté',
                        'paid' => 'Payé',
                    ]),

                Tables\Filters\Filter::make('payment_date')
                    ->label('Date de paiement')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Du'),
                        Forms\Components\DatePicker::make('to')
                            ->label('Au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_date', '>=', $date),
                            )
                            ->when($data['to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_date', '<=', $date),
                            );
                    }),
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
                        ->label('Supprimer la sélection'),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Ajouter une dépense'),
            ])
            ->defaultSort('payment_date', 'desc')
            ->groups([
                Tables\Grouping\Group::make('category.name')
                    ->label('Catégorie')
                    ->collapsible(),
                Tables\Grouping\Group::make('status')
                    ->label('Statut')
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
          //  RelationManagers\DocumentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdministrativeExpences::route('/'),
            'create' => Pages\CreateAdministrativeExpence::route('/create'),
            'view' => Pages\ViewAdministrativeExpence::route('/{record}'),
            'edit' => Pages\EditAdministrativeExpence::route('/{record}/edit'),
        ];
    }
}
