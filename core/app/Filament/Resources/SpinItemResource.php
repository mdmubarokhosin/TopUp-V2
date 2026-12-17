<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SpinItemResource\Pages;
use App\Models\SpinItem;
use App\Models\Categorie;
use App\Models\Product;
use App\Models\Variation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SpinItemResource extends Resource
{
    protected static ?string $model = SpinItem::class;

    protected static ?string $navigationIcon = 'heroicon-m-gift';
    protected static ?string $navigationGroup = 'Spin Wheel System';
    protected static ?string $navigationLabel = 'Spin Items';
    protected static ?string $pluralModelLabel = 'Spin Items';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Item Configuration')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Item Name')
                            ->required(),

                        Forms\Components\Select::make('type')
                            ->label('Reward Type')
                            ->options([
                                'wallet' => 'Wallet (Main Balance)',
                                'diamond' => 'Diamond (In-Game / Orderable Product)',
                                'loss' => 'Better Luck Next Time',
                            ])
                            ->live()
                            ->required(),

                        Forms\Components\TextInput::make('value')
                            ->label('Value / Amount (শুধু Wallet টাইপের জন্য প্রযোজ্য)')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        Forms\Components\TextInput::make('probability')
                            ->label('Winning Probability (%)')
                            ->numeric()
                            ->required(),

                        Forms\Components\ColorPicker::make('bg_color')
                            ->label('Wheel Slice Color (HEX)')
                            ->default('#ffcc00')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Checkout Product Link (শুধু Diamond টাইপের জন্য)')
                    ->description('এই আইটেমটি জিতলে ইউজার যে প্রোডাক্ট/প্যাকেজটি অটো-লক সিলেক্টেড অবস্থায় সরাসরি অর্ডার করতে পারবে, সেটা এখানে বেছে দিন।')
                    ->schema([
                        Forms\Components\Select::make('categorie_filter')
                            ->label('Category (শুধু ফিল্টার করার জন্য, সেভ হবে না)')
                            ->options(fn () => Categorie::query()->pluck('title', 'id'))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->dehydrated(false)
                            ->afterStateHydrated(function (Forms\Components\Select $component, $state, $record) {
                                if ($record && $record->product_id) {
                                    $product = Product::find($record->product_id);
                                    if ($product) {
                                        $component->state($product->categorie_id);
                                    }
                                }
                            })
                            ->afterStateUpdated(function (Set $set) {
                                $set('product_id', null);
                                $set('variation_id', null);
                            }),

                        Forms\Components\Select::make('product_id')
                            ->label('Product')
                            ->options(function (Get $get) {
                                $categoryId = $get('categorie_filter');
                                $query = Product::query();
                                if ($categoryId) {
                                    $query->where('categorie_id', $categoryId);
                                }
                                return $query->pluck('title', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('variation_id', null))
                            ->required(fn (Get $get) => $get('type') === 'diamond')
                            ->visible(fn (Get $get) => $get('type') === 'diamond'),

                        Forms\Components\Select::make('variation_id')
                            ->label('Variation / Package')
                            ->options(function (Get $get) {
                                $productId = $get('product_id');
                                if (! $productId) {
                                    return [];
                                }
                                return Variation::query()
                                    ->where('product_id', $productId)
                                    ->get()
                                    ->mapWithKeys(fn ($variation) => [
                                        $variation->id => $variation->title . ' — ৳' . $variation->price,
                                    ]);
                            })
                            ->searchable()
                            ->preload()
                            ->required(fn (Get $get) => $get('type') === 'diamond')
                            ->visible(fn (Get $get) => $get('type') === 'diamond')
                            ->helperText('ইউজার এই ভ্যারিয়েশনের আসল দাম দিয়েই অর্ডার করবে (ফ্রি দেওয়া হবে না, শুধু সিলেকশন লক থাকবে)।'),
                    ])
                    ->visible(fn (Get $get) => $get('type') === 'diamond')
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Item Name')->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Type')->badge(),
                Tables\Columns\TextColumn::make('value')->label('Value')->alignCenter(),
                Tables\Columns\TextColumn::make('probability')->label('Chance')->suffix('%')->alignCenter(),
                Tables\Columns\TextColumn::make('product.title')
                    ->label('Linked Product')
                    ->placeholder('— লিংক করা নেই —')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('variation.title')
                    ->label('Linked Variation')
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListSpinItems::route('/'),
            'create' => Pages\CreateSpinItem::route('/create'),
            'edit' => Pages\EditSpinItem::route('/{record}/edit'),
        ];
    }
}
