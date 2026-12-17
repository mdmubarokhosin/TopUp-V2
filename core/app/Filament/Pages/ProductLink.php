<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Actions\Action as HeaderAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action as TableAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

/**
 * 🔗 Product Link System
 * এই পেজ থেকে যেকোনো প্রোডাক্ট সিলেক্ট করে তার জন্য একটি এক্সটার্নাল লিংক সেট করা যাবে।
 * লিংক এনাবল থাকলে ইউজার সাইটে ঐ প্রোডাক্টে ক্লিক করলে সরাসরি সেই লিংকে চলে যাবে।
 * Disable বা "Normal" করলে আগের মতো topup/checkout পেজে নিয়ে যাবে।
 */
class ProductLink extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationLabel = 'Product Link';

    protected static ?string $title = 'Product Link';

    protected static ?string $navigationGroup = 'Products';

    protected static ?int $navigationSort = 11;

    protected static string $view = 'filament.pages.product-link';

    /**
     * হেডার অ্যাকশন: নতুন প্রোডাক্টে লিংক যুক্ত করা
     */
    protected function getHeaderActions(): array
    {
        return [
            HeaderAction::make('addProductLink')
                ->label('Existing Product কে Link করো')
                ->icon('heroicon-o-link')
                ->color('primary')
                ->modalHeading('প্রোডাক্টে Link যুক্ত করুন')
                ->modalSubmitActionLabel('Save Changes')
                ->form([
                    Select::make('product_id')
                        ->label('Product Selection')
                        ->helperText('যে প্রোডাক্টে লিংক যুক্ত করতে চান, সেটি সিলেক্ট করুন।')
                        ->options(fn () => Product::query()
                            ->orderBy('title')
                            ->pluck('title', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('external_link')
                        ->label('Edit text link')
                        ->helperText('যে লিংকে ইউজারকে নিয়ে যেতে চান, সেই সম্পূর্ণ URL দিন। (যেমন: https://example.com)')
                        ->url()
                        ->required()
                        ->maxLength(1000),
                    Toggle::make('link_enabled')
                        ->label('Enable')
                        ->helperText('অন থাকলে ইউজার সাইট থেকে ক্লিক করলে উপরের লিংকে যাবে, অফ থাকলে আগের মতো topup/checkout এ যাবে।')
                        ->default(true),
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
                        'external_link' => $data['external_link'],
                        'link_enabled' => $data['link_enabled'],
                    ]);

                    Notification::make()
                        ->title('প্রোডাক্ট লিংক সফলভাবে সেভ করা হয়েছে')
                        ->success()
                        ->send();
                }),
        ];
    }

    /**
     * নিচের টেবিল: যেসব প্রোডাক্টে লিংক যুক্ত করা আছে তার লিস্ট
     */
    public function table(Table $table): Table
    {
        return $table
            ->query(Product::query()->whereNotNull('external_link'))
            ->emptyStateHeading('এখনো কোনো প্রোডাক্টে Link যুক্ত করা হয়নি')
            ->emptyStateDescription('উপরের "Existing Product কে Link করো" বাটনে ক্লিক করে একটি প্রোডাক্টে লিংক যুক্ত করুন।')
            ->emptyStateIcon('heroicon-o-link')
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
                TextColumn::make('external_link')
                    ->label('Link')
                    ->limit(40)
                    ->copyable()
                    ->url(fn (Product $record) => $record->external_link)
                    ->openUrlInNewTab(),
                ToggleColumn::make('link_enabled')
                    ->label('Enable / Disable')
                    ->afterStateUpdated(function (Product $record, $state): void {
                        Notification::make()
                            ->title($state
                                ? $record->title.' এর Link এনাবল করা হয়েছে'
                                : $record->title.' এর Link ডিজেবল করা হয়েছে (এখন topup/checkout এ যাবে)')
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                TableAction::make('editLink')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->color('gray')
                    ->modalHeading(fn (Product $record) => $record->title.' এর Link এডিট করুন')
                    ->modalSubmitActionLabel('Save Changes')
                    ->fillForm(fn (Product $record): array => [
                        'external_link' => $record->external_link,
                        'link_enabled' => $record->link_enabled,
                    ])
                    ->form([
                        TextInput::make('external_link')
                            ->label('Edit text link')
                            ->url()
                            ->required()
                            ->maxLength(1000),
                        Toggle::make('link_enabled')
                            ->label('Enable'),
                    ])
                    ->action(function (Product $record, array $data): void {
                        $record->update([
                            'external_link' => $data['external_link'],
                            'link_enabled' => $data['link_enabled'],
                        ]);

                        Notification::make()
                            ->title('প্রোডাক্ট লিংক সফলভাবে আপডেট করা হয়েছে')
                            ->success()
                            ->send();
                    }),
                TableAction::make('viewProduct')
                    ->label('Product')
                    ->icon('heroicon-o-cube')
                    ->color('gray')
                    ->url(fn (Product $record): string => ProductResource::getUrl('edit', ['record' => $record])),
                TableAction::make('makeNormal')
                    ->label('Normal')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Link সরিয়ে Normal করুন')
                    ->modalDescription('এই প্রোডাক্টের Link মুছে যাবে এবং ইউজার সাইট থেকে ক্লিক করলে আগের মতো topup/checkout পেজে যাবে। আপনি কি নিশ্চিত?')
                    ->action(function (Product $record): void {
                        $record->update([
                            'external_link' => null,
                            'link_enabled' => false,
                        ]);

                        Notification::make()
                            ->title('প্রোডাক্টটি Normal করা হয়েছে')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('id', 'desc');
    }
}
