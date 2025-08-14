<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Filament\Resources\PaymentResource\RelationManagers;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Paiements';

    protected static ?string $modelLabel = 'paiement';

    protected static ?string $pluralModelLabel = 'paiements';

    protected static ?string $navigationGroup = 'Gestion financière';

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
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('amount')
                        ->required()
                        ->numeric()
                        ->prefix('CDF/USD')
                        ->label('Montant')
                        ->columnSpan(1),

                    Forms\Components\Select::make('currency')
                        ->required()
                        ->options([
                            'CDF' => 'Franc Congolais (CDF)',
                            'USD' => 'Dollar Américain (USD)',
                        ])
                        ->default('CDF')
                        ->label('Devise')
                        ->columnSpan(1),

                    Forms\Components\Select::make('payment_method')
                        ->required()
                        ->options([
                            'cash' => 'Espèces',
                            'bank_transfer' => 'Virement bancaire',
                            'mobile_money' => 'Mobile Money',
                            'check' => 'Chèque',
                        ])
                        ->label('Méthode de paiement')
                        ->columnSpan(1),
                ])->columns(2),

            Forms\Components\Section::make('Détails supplémentaires')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->required()
                        ->options([
                            'pending' => 'En attente',
                            'completed' => 'Complété',
                            'failed' => 'Échoué',
                            'refunded' => 'Remboursé',
                        ])
                        ->label('Statut'),

                    Forms\Components\DateTimePicker::make('payment_date')
                        ->required()
                        ->label('Date de paiement')
                        ->default(now()),

                    Forms\Components\Select::make('student_id')
                        ->relationship('student', 'matricule') // Assurez-vous que cette relation existe
                        ->required()
                        ->label('Étudiant')
                        ->searchable()
                        ->preload()
                        ->createOptionForm([ // Ajout d'un formulaire de création si nécessaire
                            Forms\Components\TextInput::make('name')
                                ->required()
                                ->label('Nom complet'),
                            // Ajoutez d'autres champs étudiants si besoin
                        ]),

                    Forms\Components\Select::make('academic_fee_id')
                       //->relationship('academicFee', 'name') // Assurez-vous que cette relation existe
                        ->required()
                        ->label('Frais académique')
                        ->searchable()
                        ->preload(),

                    Forms\Components\FileUpload::make('receipt_url') // Correction du nom du champ (receipt au lieu de receipt)
                        ->label('Reçu')
                        ->directory('payment-receipts')
                        ->downloadable()
                        ->openable()
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('notes')
                        ->label('Notes')
                        ->columnSpanFull()
                        ->rows(3),
                ])->columns(2),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('reference')
                ->searchable()
                ->label('Référence')
                ->sortable(),

            Tables\Columns\TextColumn::make('amount')
                ->numeric()
                ->prefix('CDF ')
                ->sortable()
                ->label('Montant')
                ->color('success'),

            Tables\Columns\TextColumn::make('student.user_id') // Utilisation correcte de la relation
                ->label('Étudiant')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('payment_method')
                ->label('Méthode')
                ->formatStateUsing(fn (string $state): string =>
                    match ($state) {
                        'cash' => 'Espèces',
                        'bank_transfer' => 'Virement',
                        'mobile_money' => 'Mobile',
                        'check' => 'Chèque',
                        default => $state,
                    })
                ->badge()
                ->color(fn (string $state): string =>
                    match ($state) {
                        'cash' => 'gray',
                        'bank_transfer' => 'info',
                        'mobile_money' => 'success',
                        'check' => 'warning',
                        default => 'primary',
                    }),

            Tables\Columns\TextColumn::make('status')
                ->label('Statut')
                ->badge()
                ->color(fn (string $state): string =>
                    match ($state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                        'failed' => 'danger',
                        'refunded' => 'info',
                        default => 'gray',
                    })
                ->formatStateUsing(fn (string $state): string =>
                    match ($state) {
                        'pending' => 'En attente',
                        'completed' => 'Complété',
                        'failed' => 'Échoué',
                        'refunded' => 'Remboursé',
                        default => $state,
                    }),

            Tables\Columns\TextColumn::make('payment_date')
                ->dateTime('d/m/Y H:i')
                ->sortable()
                ->label('Date'),
        ])
        ->filters([
            // Filtres inchangés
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
            ]),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make()
                    ->label('Supprimer sélection'),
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'view' => Pages\ViewPayment::route('/{record}'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
