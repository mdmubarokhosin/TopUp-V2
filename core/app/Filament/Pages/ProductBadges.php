<?php

namespace App\Filament\Pages;

use App\Models\Product;
use App\Settings\GeneralSettings;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action as TableAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Actions\Action as HeaderAction;

/**
 * 🏷️ Product Badge System
 * এই পেজ থেকে যেকোনো প্রোডাক্ট সিলেক্ট করে তার badge text, badge background color
 * সেট করা যাবে এবং প্রতিটি প্রোডাক্টের badge আলাদাভাবে অন/অফ করা যাবে।
 * সাথে "সব Badge অন" এবং "সব Badge অফ" করার বাল্ক সিস্টেমও থাকবে।
 */
class ProductBadges extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Product Badge';

    protected static ?string $title = 'Product Badge';

    protected static ?string $navigationGroup = 'Products';

    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.product-badges';

    /**
     * উপরে হেডার অ্যাকশন: সব Badge অন / সব Badge অফ
     */
    protected function getHeaderActions(): array
    {
        return [
            HeaderAction::make('enableAllBadges')
                ->label('সব Badge অন করুন')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('সব প্রোডাক্টের Badge অন করুন')
                ->modalDescription('এই কাজটি করলে সব প্রোডাক্টের Badge (যেসব প্রোডাক্টে Badge Text সেট করা আছে) একসাথে অন হয়ে যাবে। আপনি কি নিশ্চিত?')
                ->action(function (): void {
                    Product::query()->update(['badge_enabled' => true]);

                    Notification::make()
                        ->title('সব প্রোডাক্টের Badge অন করা হয়েছে')
                        ->success()
                        ->send();
                }),

            HeaderAction::make('disableAllBadges')
                ->label('সব Badge অফ করুন')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('সব প্রোডাক্টের Badge অফ করুন')
                ->modalDescription('এই কাজটি করলে সব প্রোডাক্টের Badge একসাথে অফ হয়ে যাবে এবং ওয়েবসাইটে কোনো প্রোডাক্টে Badge দেখাবে না। আপনি কি নিশ্চিত?')
                ->action(function (): void {
                    Product::query()->update(['badge_enabled' => false]);

                    Notification::make()
                        ->title('সব প্রোডাক্টের Badge অফ করা হয়েছে')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function table(Table $table): Table
    {
        $defaultColor = app(GeneralSettings::class)->badge_background_color ?? '#e02424';

        return $table
            ->query(Product::query()->orderBy('title'))
            ->emptyStateHeading('কোনো প্রোডাক্ট পাওয়া যায়নি')
            ->emptyStateIcon('heroicon-o-tag')
            ->columns([
                ImageColumn::make('image_url')
                    ->label('Image'),
                TextColumn::make('title')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                TextColumn::make('categorie.title')
                    ->label('Category')
                    ->badge(),
                TextColumn::make('badge_text')
                    ->label('Badge Text')
                    ->placeholder('— সেট করা নেই —')
                    ->searchable(),
                ColorColumn::make('badge_bg_color')
                    ->label('Badge Color')
                    ->default($defaultColor),
                ToggleColumn::make('badge_enabled')
                    ->label('Badge Enabled')
                    ->afterStateUpdated(function (Product $record, $state): void {
                        Notification::make()
                            ->title($state
                                ? $record->title.' এর Badge অন করা হয়েছে'
                                : $record->title.' এর Badge অফ করা হয়েছে')
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                TableAction::make('setBadge')
                    ->label('Set Badge')
                    ->icon('heroicon-o-pencil-square')
                    ->color('gray')
                    ->modalHeading(fn (Product $record) => $record->title.' এর জন্য Badge সেট করুন')
                    ->modalSubmitActionLabel('সেভ করুন')
                    ->fillForm(fn (Product $record): array => [
                        'badge_text' => $record->badge_text,
                        'badge_bg_color' => $record->badge_bg_color,
                        'badge_enabled' => $record->badge_enabled,
                    ])
                    ->form([
                        TextInput::make('badge_text')
                            ->label('Badge Text')
                            ->placeholder('যেমন: Auto Delivery, Hot, New')
                            ->maxLength(255),
                        ColorPicker::make('badge_bg_color')
                            ->label('Badge Background Color')
                            ->helperText('খালি রাখলে Settings এর গ্লোবাল Badge কালার ব্যবহার হবে।'),
                        Toggle::make('badge_enabled')
                            ->label('এই প্রোডাক্টের Badge অন থাকবে')
                            ->default(true),
                    ])
                    ->action(function (Product $record, array $data): void {
                        $record->update([
                            'badge_text' => $data['badge_text'],
                            'badge_bg_color' => $data['badge_bg_color'],
                            'badge_enabled' => $data['badge_enabled'],
                        ]);

                        Notification::make()
                            ->title('Badge সফলভাবে আপডেট করা হয়েছে')
                            ->success()
                            ->send();
                    }),
                TableAction::make('clearBadge')
                    ->label('Clear')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Badge মুছে ফেলুন')
                    ->modalDescription('এই প্রোডাক্টের Badge Text ও Color মুছে যাবে। আপনি কি নিশ্চিত?')
                    ->visible(fn (Product $record) => !empty($record->badge_text))
                    ->action(function (Product $record): void {
                        $record->update([
                            'badge_text' => null,
                            'badge_bg_color' => null,
                            'badge_enabled' => true,
                        ]);

                        Notification::make()
                            ->title('Badge মুছে ফেলা হয়েছে')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('title');
    }
}
