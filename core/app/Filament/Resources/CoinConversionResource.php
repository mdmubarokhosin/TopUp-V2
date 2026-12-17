<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CoinConversionResource\Pages;
use App\Models\CoinConversion;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\QueryBuilder;
use Filament\Tables\Filters\QueryBuilder\Constraints\DateConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\NumberConstraint;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CoinConversionResource extends Resource
{
    protected static ?string $model = CoinConversion::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?string $navigationLabel = 'Coin Conversions';
    protected static ?string $navigationGroup = 'Referral & Earn';
    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('coin_amount')
                    ->label('Gold Coin')
                    ->sortable(),
                TextColumn::make('money_amount')
                    ->label('Money')
                    ->formatStateUsing(fn ($state) => price($state))
                    ->sortable(),
                TextColumn::make('rate_used')
                    ->label('Rate Used (Money / Coin)')
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn (string $state): string => __(strtoupper($state))),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                QueryBuilder::make()
                    ->constraints([
                        NumberConstraint::make('coin_amount'),
                        NumberConstraint::make('money_amount'),
                        DateConstraint::make('created_at'),
                    ])
                    ->constraintPickerColumns(2),
            ])
            ->actions([])
            ->bulkActions([])
            ->deferLoading()
            ->paginated([10, 25, 50, 100, 200, 500, 1000]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('user');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoinConversions::route('/'),
        ];
    }
}
