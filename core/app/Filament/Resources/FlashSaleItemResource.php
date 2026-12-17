<?php

namespace App\Filament\Resources;

use App\Models\FlashSaleItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Resources\FlashSaleItemResource\Pages;
use Illuminate\Database\Eloquent\Builder;

class FlashSaleItemResource extends Resource
{
    protected static ?string $model = FlashSaleItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'Flash Sale';

    protected static ?string $modelLabel = 'Flash Sale Item';

    protected static ?int $navigationSort = 14;

    protected static ?string $navigationGroup = 'Frontend';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        Select::make('product_id')
                            ->label('Item Linked (Product)')
                            ->relationship(name: 'product', titleAttribute: 'title')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Enable / Disable')
                            ->helperText('বন্ধ করলে হোম পেইজ থেকে সাথে সাথে এই কার্ডটি লুকানো থাকবে।')
                            ->default(true)
                            ->required(),

                        TextInput::make('discount_price')
                            ->label('Discount Price (পুরাতন/ক্রস আউট প্রাইস)')
                            ->numeric()
                            ->prefix('৳')
                            ->helperText('এই মূল্যটি কেটে (strikethrough) দেখানো হবে। ফাঁকা রাখলে দেখানো হবে না।'),

                        TextInput::make('offer_price')
                            ->label('Offer Price (ফ্ল্যাশ সেল মূল্য)')
                            ->numeric()
                            ->prefix('৳')
                            ->required(),

                        DateTimePicker::make('ends_at')
                            ->label('Ends Time')
                            ->native(false)
                            ->seconds(false)
                            ->helperText('এই সময় পার হয়ে গেলে কার্ডটি অটোমেটিক হোম পেইজ থেকে হাইড হয়ে যাবে। ফাঁকা রাখলে কখনো মেয়াদ শেষ হবে না।'),

                        TextInput::make('order_column')
                            ->label('Order')
                            ->numeric()
                            ->default(0)
                            ->helperText('ছোট নাম্বার আগে দেখাবে (একাধিক ফ্ল্যাশ সেল আইটেম থাকলে)।'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                ImageColumn::make('product.image_url')
                    ->label('Image'),
                TextColumn::make('product.title')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('discount_price')
                    ->label('Discount Price')
                    ->money('BDT')
                    ->sortable(),
                TextColumn::make('offer_price')
                    ->label('Offer Price')
                    ->money('BDT')
                    ->sortable(),
                TextColumn::make('ends_at')
                    ->label('Ends At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->placeholder('কখনো শেষ হবে না'),
                TextColumn::make('status')
                    ->label('Status')
                    ->state(function (FlashSaleItem $record): string {
                        if (!$record->is_active) {
                            return 'Disabled';
                        }
                        if ($record->is_expired) {
                            return 'Expired';
                        }
                        return 'Running';
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Running' => 'success',
                        'Expired' => 'danger',
                        'Disabled' => 'gray',
                    }),
                IconColumn::make('is_active')
                    ->label('Enabled')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('order_column')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order_column', 'asc')
            ->searchPlaceholder('Search (Product)')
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
            ])
            ->reorderable('order_column')
            ->paginated([10, 25, 50, 100]);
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
            'index' => Pages\ListFlashSaleItems::route('/'),
            'create' => Pages\CreateFlashSaleItem::route('/create'),
            'edit' => Pages\EditFlashSaleItem::route('/{record}/edit'),
        ];
    }
}
