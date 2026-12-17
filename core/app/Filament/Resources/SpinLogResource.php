<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SpinLogResource\Pages;
use App\Models\SpinLog;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SpinLogResource extends Resource
{
    protected static ?string $model = SpinLog::class;
    
    protected static ?string $navigationIcon = 'heroicon-m-clipboard-document-list';
    protected static ?string $navigationGroup = 'Spin Wheel System';
    protected static ?string $navigationLabel = 'Spin Logs';
    protected static ?string $pluralModelLabel = 'Spin Logs';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user_id')
                    ->label('User Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->getStateUsing(fn ($record) => $record->user?->name ?? 'Unknown User'),

                Tables\Columns\TextColumn::make('user_email')
                    ->label('Email')
                    ->color('gray')
                    ->getStateUsing(fn ($record) => $record->user?->email ?? 'N/A'),

                Tables\Columns\TextColumn::make('spin_item_id')
                    ->label('Rewarded Item')
                    ->weight('bold')
                    ->getStateUsing(fn ($record) => $record->spinItem?->name ?? 'Deleted Item'),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn ($record): string => match ($record->spinItem?->type) {
                        'wallet' => 'warning',
                        'diamond' => 'info',
                        'loss' => 'danger',
                        default => 'gray',
                    })
                    ->getStateUsing(fn ($record) => $record->spinItem?->type ?? 'unknown'),

                Tables\Columns\IconColumn::make('is_claimed')
                    ->label('Checkout Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-clock')
                    ->trueColor('success')
                    ->falseColor('warning')
                    ->tooltip(fn ($record) => $record->is_claimed ? 'অর্ডার করা হয়ে গেছে (Claimed)' : 'এখনো অর্ডার করা হয়নি (Pending)')
                    ->getStateUsing(fn ($record) => (bool) ($record->is_claimed ?? false)),

                Tables\Columns\TextColumn::make('order_id')
                    ->label('Linked Order')
                    ->placeholder('— নেই —')
                    ->url(fn ($record) => $record->order_id ? route('filament.admin.resources.orders.edit', $record->order_id) : null)
                    ->color('primary'),

                Tables\Columns\TextColumn::make('claimed_at')
                    ->label('Claimed At')
                    ->dateTime('d M, Y h:i A')
                    ->placeholder('—')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Spun At')
                    ->dateTime('d M, Y h:i A')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_claimed')
                    ->label('Checkout Status')
                    ->placeholder('সব')
                    ->trueLabel('Claimed (অর্ডার করা হয়েছে)')
                    ->falseLabel('Pending (এখনো অর্ডার করা হয়নি)'),
            ])
            ->actions([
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
            'index' => Pages\ListSpinLogs::route('/'),
        ];
    }
}