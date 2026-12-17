<?php

namespace App\Filament\Pages;

use App\Settings\GeneralSettings;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;

class CoinManagement extends SettingsPage
{
    protected static string $settings = GeneralSettings::class;

    protected static ?string $navigationLabel = 'Coin Management';
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?int $navigationSort = 21;
    protected static ?string $navigationGroup = 'Settings';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Referral Bonus')
                    ->description('রেফারেল সিস্টেমের গোল্ড কয়েন বোনাস এখান থেকে নিয়ন্ত্রণ করুন')
                    ->schema([
                        Toggle::make('enable_referral_system')
                            ->label('Enable Referral System')
                            ->columnSpanFull(),
                        TextInput::make('referrer_bonus_coin')
                            ->label('Referrer Bonus (Gold Coin)')
                            ->helperText('যিনি রেফার করবেন তিনি কত Gold Coin পাবেন')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                        TextInput::make('new_user_bonus_coin')
                            ->label('New User Bonus (Gold Coin)')
                            ->helperText('যিনি রেফারেল লিংকে জয়েন করবেন তিনি কত Gold Coin পাবেন')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                    ])->columns(2),

                Section::make('Coin To Money Conversion')
                    ->description('Gold Coin থেকে টাকায় কনভার্সন রেট এখান থেকে নিয়ন্ত্রণ করুন')
                    ->schema([
                        Toggle::make('enable_coin_convert')
                            ->label('Enable Coin Conversion')
                            ->columnSpanFull(),
                        TextInput::make('coin_convert_coin_amount')
                            ->label('Coin Amount')
                            ->helperText('উদাহরণঃ 1000')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                        TextInput::make('coin_convert_money_amount')
                            ->label('Equivalent Money')
                            ->helperText('উদাহরণঃ 100 (উপরের Coin Amount = এই টাকা)')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                        TextInput::make('min_coin_to_convert')
                            ->label('Minimum Coin Required To Convert')
                            ->helperText('এর কম কয়েন থাকলে ইউজার কনভার্ট করতে পারবে না')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                    ])->columns(3),
            ]);
    }
}
