<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Actions\Action as HeaderAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action as TableAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class PremiumProducts extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationLabel = 'Premium Product';

    protected static ?string $title = 'Premium Product';

    protected static ?string $navigationGroup = 'Products';

    protected static ?int $navigationSort = 9;

    protected static string $view = 'filament.pages.premium-products';

    /**
     * হেডার অ্যাকশন: "Existing Product থেকে Premium Convert করো"
     */
    protected function getHeaderActions(): array
    {
        return [
            HeaderAction::make('convertToPremium')
                ->label('Existing Product থেকে Premium Convert করো')
                ->icon('heroicon-o-arrow-up-circle')
                ->color('warning')
                ->modalHeading('Product কে Premium এ Convert করুন')
                ->modalSubmitActionLabel('Submit')
                ->form([
                    Select::make('product_id')
                        ->label('Selection Products')
                        ->helperText('যে প্রোডাক্টটিকে Premium বানাতে চান, সেটি সিলেক্ট করুন।')
                        ->options(fn () => Product::query()
                            ->where(function ($query) {
                                $query->where('is_premium', false)
                                    ->orWhereNull('is_premium');
                            })
                            ->orderBy('title')
                            ->pluck('title', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('premium_unlock_target')
                        ->label('Target Unlock')
                        ->helperText('ইউজারের মোট খরচ (Total Spent) এই এমাউন্টে পৌঁছালে প্রোডাক্টটি তার জন্য আনলক হবে।')
                        ->numeric()
                        ->minValue(0)
                        ->required()
                        ->prefix('৳'),
                ])
                ->action(function (array $data): void {
                    $product = Product::find($data['product_id']);

                    if (!$product) {
                        Notification::make()
                            ->title('প্রোডাক্টটি খুঁজে পাওয়া যায়নি')
                            ->danger()
                            ->send();

                        return;
                    }

                    $product->update([
                        'is_premium' => true,
                        'premium_unlock_target' => $data['premium_unlock_target'],
                    ]);

                    Notification::make()
                        ->title('প্রোডাক্টটি সফলভাবে Premium করা হয়েছে')
                        ->success()
                        ->send();
                }),
        ];
    }

    /**
     * নিচের টেবিল: Premium Product List
     */
    public function table(Table $table): Table
    {
        return $table
            ->query(Product::query()->where('is_premium', true))
            ->emptyStateHeading('এখনো কোনো Premium Product যোগ করা হয়নি')
            ->emptyStateDescription('উপরের "Existing Product থেকে Premium Convert করো" বাটনে ক্লিক করে একটি প্রোডাক্টকে Premium বানান।')
            ->emptyStateIcon('heroicon-o-star')
            ->columns([
                ImageColumn::make('image_url')
                    ->label('Image'),
                TextColumn::make('title')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('categorie.title')
                    ->label('Category')
                    ->badge(),
                TextColumn::make('premium_unlock_target')
                    ->label('Unlock Target')
                    ->money('BDT')
                    ->sortable(),
                ToggleColumn::make('status')
                    ->label('Status'),
            ])
            ->actions([
                TableAction::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->color('gray')
                    ->url(fn (Product $record): string => ProductResource::getUrl('edit', ['record' => $record])),
                TableAction::make('convertToNormal')
                    ->label('Normal Product এ Convert')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Normal Product এ ফিরিয়ে নিন')
                    ->modalDescription('এই প্রোডাক্টটি আর Premium থাকবে না, সব ইউজার সরাসরি কিনতে পারবে। আপনি কি নিশ্চিত?')
                    ->action(function (Product $record): void {
                        $record->update([
                            'is_premium' => false,
                            'premium_unlock_target' => 0,
                        ]);

                        Notification::make()
                            ->title('প্রোডাক্টটি Normal Product এ Convert করা হয়েছে')
                            ->success()
                            ->send();
                    }),
                DeleteAction::make(),
            ])
            ->defaultSort('id', 'desc');
    }
}