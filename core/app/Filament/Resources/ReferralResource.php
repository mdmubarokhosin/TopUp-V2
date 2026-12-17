<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferralResource\Pages;
use App\Models\Referral;
use App\Models\User;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ReferralResource extends Resource
{
    protected static ?string $model = Referral::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Referrals';
    protected static ?string $navigationGroup = 'Referral & Earn';
    protected static ?int $navigationSort = 1;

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
                TextColumn::make('referrer.name')
                    ->label('Referrer')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('referred.name')
                    ->label('New User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('referrer_bonus_coin')
                    ->label('Referrer Coin')
                    ->sortable(),
                TextColumn::make('new_user_bonus_coin')
                    ->label('New User Coin')
                    ->sortable(),
                TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Referral::STATUS_SUCCESS => 'success',
                        Referral::STATUS_BLOCKED => 'danger',
                        Referral::STATUS_CANCELLED => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => __(strtoupper($state)))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        Referral::STATUS_SUCCESS => 'Success',
                        Referral::STATUS_BLOCKED => 'Blocked',
                        Referral::STATUS_CANCELLED => 'Cancelled',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('cancelBonus')
                    ->label('Cancel Bonus')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription('এই রেফারেলের বোনাস কয়েন উভয় ইউজারের একাউন্ট থেকে ফেরত নেওয়া হবে। আপনি কি নিশ্চিত?')
                    ->visible(fn (Referral $record): bool => $record->status === Referral::STATUS_SUCCESS)
                    ->action(function (Referral $record) {
                        DB::transaction(function () use ($record) {
                            $referrer = User::where('id', $record->referrer_id)->lockForUpdate()->first();
                            if ($referrer) {
                                $referrer->gold_coin = max(0, $referrer->gold_coin - $record->referrer_bonus_coin);
                                $referrer->save();
                            }

                            $referred = User::where('id', $record->referred_id)->lockForUpdate()->first();
                            if ($referred) {
                                $referred->gold_coin = max(0, $referred->gold_coin - $record->new_user_bonus_coin);
                                $referred->save();
                            }

                            $record->status = Referral::STATUS_CANCELLED;
                            $record->remarks = 'Bonus cancelled by admin.';
                            $record->save();
                        }, 5);
                    }),
            ])
            ->bulkActions([])
            ->deferLoading()
            ->paginated([10, 25, 50, 100, 200, 500, 1000]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['referrer', 'referred']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReferrals::route('/'),
        ];
    }
}
