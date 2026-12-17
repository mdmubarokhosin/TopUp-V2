<?php

namespace App\Filament\Pages;

use App\Constants\TopupProvider;
use App\Settings\GeneralSettings;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Get;
use Filament\Pages\SettingsPage;
use Webbingbrasil\FilamentCopyActions\Forms\Actions\CopyAction;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class Settings extends SettingsPage
{
    protected static string $settings = GeneralSettings::class;
    protected static ?string $navigationLabel = 'System Settings';
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?int $navigationSort = 20;
    protected static ?string $navigationGroup = 'Settings';

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['google_callback'] = config('services.google.redirect');
        $data['cron_job'] = "curl -s " . route('cron') . " >/dev/null 2>&1";
        return $data;
    }

    public function form(\Filament\Forms\Form $form): \Filament\Forms\Form
    {
        return $form
            ->schema([
                Tabs::make('Settings')
                    ->tabs([
                        // ------------------ General Tab ------------------
                        Tabs\Tab::make('General')
                            ->icon('heroicon-m-adjustments-horizontal')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        TextInput::make('site_name')->label('Site Name')->required(),
                                        TextInput::make('site_title')->label('Site Title')->required(),
                                        TextInput::make('home_title')->label('Home Page Title')->required(),
                                        TextInput::make('paginate_per_page')->label('Paginate Per Page')->numeric()->required(),
                                        TextInput::make('base_currency')->label('Currency Code')->required(),
                                        TextInput::make('currency_symbol')->label('Currency Symbol')->required(),
                                        FileUpload::make('logo')->label('Logo')->image()->directory('settings')->moveFiles(),
                                        FileUpload::make('favicon')->label('Favicon')->image()->directory('settings')->moveFiles(),
                                        TextInput::make('google_client_id')->label('Google Client Id'),
                                        TextInput::make('google_client_secret')->label('Google Client Secret'),
                                        TextInput::make('google_callback')->label('Google Callback')->suffixAction(CopyAction::make())->readOnly(),
                                        TextInput::make('cron_job')->label('Cron Job Command')->suffixAction(CopyAction::make())->readOnly(),
                                        TextInput::make('support_time')->label('Support Time'),
                                        Textarea::make('header_tags')->label('Header Tags')->hintIcon('heroicon-m-question-mark-circle', tooltip: 'Enter Header tags, custom JS, or CSS')->maxLength(10000)->rows(6)->columnSpanFull(),
                                        Textarea::make('footer_js')->label('Custom JS')->hintIcon('heroicon-m-question-mark-circle', tooltip: 'Enter JavaScript globally')->maxLength(10000)->rows(6)->columnSpanFull(),
                                    ])->columns(2),
                                Section::make()->schema([
                                    Toggle::make('wallet')->label('Enable User Wallet'),
                                ])->columns(2),
                            ]),

                        // ------------------ VIP System Tab ------------------
                        Tabs\Tab::make('VIP System')
                            ->icon('heroicon-m-academic-cap')
                            ->schema([
                                Section::make()
                                    ->description('VIP সিস্টেমের সেটিংস কনফিগার করুন')
                                    ->schema([
                                        TextInput::make('vip_requirement')
                                            ->label('VIP সিস্টেমের জন্য কত টাকা টপ-আপ করতে হবে? (৳)')
                                            ->numeric()
                                            ->default(5000)
                                            ->required()
                                            ->hint('ইউজার মোট কত টাকা সফল অর্ডার করলে অটোমেটিক VIP হবে তা এখানে লিখুন')
                                            ->columnSpanFull(),
                                    ])->columns(1),
                            ]),

                        // ------------------ Mail Tab ------------------
                        Tabs\Tab::make('Mail')
                            ->icon('heroicon-m-envelope')
                            ->schema([
                                Section::make()->schema([
                                    TextInput::make('smtp_from_address')->label('SMTP From Address')->columnSpanFull(),
                                    TextInput::make('smtp_host')->label('SMTP Hostname'),
                                    TextInput::make('smtp_port')->label('SMTP Port'),
                                    TextInput::make('smtp_username')->label('SMTP Username'),
                                    TextInput::make('smtp_password')->label('SMTP Password'),
                                    TextInput::make('telegram_bot_token')->label('Telegram Bot Token'),
                                    TextInput::make('telegram_chat_id')->label('Telegram Chat ID'),
                                ])->columns(2),
                            ]),
                            
                        // ------------------ Payment Gateway Tab ------------------
                        Tabs\Tab::make('Payment Gateway')
                            ->icon('heroicon-m-credit-card')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        TextInput::make('fentaspay_brand_key')
                                            ->label('Payment Gateway Brand Key')
                                            ->required(),
                                        TextInput::make('fentaspay_url')
                                            ->label('Payment Gateway Url')
                                            ->default('https://pay.nobabpay.xyz/api')
                                            ->required(),
                                        TextInput::make('fentaspay_min_amount')
                                            ->label('Min Amount')
                                            ->required(),
                                        TextInput::make('fentaspay_max_amount')
                                            ->label('Max Amount')
                                            ->required(),
                                    ])->columns(2),
                            ]),

                        // ------------------ Social Links Tab ------------------
                        Tabs\Tab::make('Social Links')
                            ->icon('heroicon-m-link')
                            ->schema([
                                Section::make()->schema([
                                    TextInput::make('facebook_link')->label('Facebook Page URL'),
                                    TextInput::make('messenger_link')->label('Messenger URL'),
                                    TextInput::make('youtube_link')->label('YouTube Channel URL'),
                                    TextInput::make('email_address')->label('Email Address')->email(),
                                    TextInput::make('whatsapp_number')->label('WhatsApp Number'),
                                    TextInput::make('support_number')->label('Support Number'),
                                    TextInput::make('tutorial_video_link')->label('Tutorial Video Link'),
                                    TextInput::make('add_money_video_link')->label('Add Money Video Link'),
                                    TextInput::make('backup_code_video_link')->label('Backup Code Video Link'),
                                ])->columns(2),
                            ]),

                        // ------------------ Support Buttons Tab ------------------
                        Tabs\Tab::make('Support Buttons')
                            ->icon('heroicon-m-chat-bubble-left-right')
                            ->schema([
                                Section::make()->schema([
                                    Toggle::make('enable_support_buttons')
                                        ->label('Enable Support Buttons Section')
                                        ->helperText('Master switch. Turning this off hides all 3 buttons below (Telegram, Join Group, WhatsApp) at once.')
                                        ->live()
                                        ->columnSpanFull(),
                                    Toggle::make('enable_support_telegram')
                                        ->label('Show Support Telegram Button')
                                        ->hidden(fn(Get $get) => !$get('enable_support_buttons')),
                                    Toggle::make('enable_support_group')
                                        ->label('Show Join Group Button')
                                        ->hidden(fn(Get $get) => !$get('enable_support_buttons')),
                                    Toggle::make('enable_support_whatsapp')
                                        ->label('Show Support WhatsApp Button')
                                        ->hidden(fn(Get $get) => !$get('enable_support_buttons')),
                                ])->columns(2),
                            ]),

                        // ------------------ Orders Banner Tab ------------------
                        Tabs\Tab::make('Orders Banner')
                            ->icon('heroicon-m-photo')
                            ->schema([
                                Section::make()->schema([
                                    Toggle::make('enable_orders_banner')
                                        ->label('Enable')
                                        ->helperText('Latest 5 Orders কার্ডের ডিচে এই ব্যানার ইমেজ দেখানো হবে')
                                        ->live()
                                        ->columnSpanFull(),
                                    FileUpload::make('orders_banner_image')
                                        ->label('Banner Image')
                                        ->hintIcon('heroicon-m-question-mark-circle', tooltip: 'YouTube Thumbnail সাইজ সাজেস্ট করা হচ্ছে (1280x720, 16:9)')
                                        ->maxSize(10240)
                                        ->image()
                                        ->directory('settings')
                                        ->moveFiles()
                                        ->columnSpanFull()
                                        ->hidden(fn(Get $get) => !$get('enable_orders_banner')),
                                    TextInput::make('orders_banner_link')
                                        ->label('Link (Optional)')
                                        ->helperText('খালি রাখলে ইমেজে ক্লিক করলে কিছুই হবে না')
                                        ->url()
                                        ->columnSpanFull()
                                        ->hidden(fn(Get $get) => !$get('enable_orders_banner')),
                                ])->columns(1),
                            ]),

                        // ------------------ Theme Tab ------------------
                        Tabs\Tab::make('Theme')
                            ->icon('heroicon-m-paint-brush')
                            ->schema([
                                Section::make()->schema([
                                    ColorPicker::make('theme_color')->label('Theme Color'),
                                    ColorPicker::make('logo_color')->label('Logo Color'),
                                    ColorPicker::make('background_color')->label('Background Color'),
                                    ColorPicker::make('font_color')->label('Font Color'),
                                    ColorPicker::make('navigation_background_color')->label('Navigation Background Color'),
                                    ColorPicker::make('navigation_font_color')->label('Navigation Font Color'),
                                    ColorPicker::make('footer_color')->label('Footer Color'),
                                    ColorPicker::make('footer_font_color')->label('Footer Font Color'),
                                    ColorPicker::make('content_box_color')->label('Content Box Color'),
                                    ColorPicker::make('notice_background_color')->label('Notice Background Color'),
                                    ColorPicker::make('notice_font_color')->label('Notice Font Color'),
                                    ColorPicker::make('badge_background_color')->label('Badge Background Color'),
                                ])->columns(2),
                                Section::make()->schema([
                                    Toggle::make('background_image')->label('Enable Background Image'),
                                    Toggle::make('footer_menu')->label('Enable Footer Menu'),
                                    Toggle::make('enable_latest_order')->label('Enable Latest Order'),
                                ])->columns(2),
                            ]),

                        // ------------------ SEO Tab ------------------
                        Tabs\Tab::make('SEO')
                            ->icon('heroicon-m-bolt')
                            ->schema([
                                Section::make()->schema([
                                    Textarea::make('seo_description')->label('Description')->hintIcon('heroicon-m-question-mark-circle', tooltip: 'Optimize your SEO')->maxLength(10000)->rows(6)->columnSpanFull(),
                                    TagsInput::make('seo_keywords')->label('Keywords')->separator(',')->splitKeys(['Tab', ','])->columnSpanFull(),
                                    FileUpload::make('fb_og_image')->label('Facebook OG Image')->maxSize(10240)->image()->directory('settings')->moveFiles(),
                                    FileUpload::make('twitter_og_image')->label('Twitter OG Image')->maxSize(10240)->image()->directory('settings')->moveFiles(),
                                ])->columns(2),
                            ]),

                        // ------------------ Notice Tab ------------------
                        Tabs\Tab::make('Notice')
                            ->icon('heroicon-m-information-circle')
                            ->schema([
                                Section::make()->schema([
                                    Toggle::make('enable_notice')->label('Enable')->live()->columnSpanFull(),
                                    TextInput::make('notice_title')->label('Title')->hidden(fn(Get $get) => !$get('enable_notice')),
                                    Textarea::make('notice_content')->label('Description')->rows(6)->hidden(fn(Get $get) => !$get('enable_notice'))->columnSpanFull(),
                                ])->columns(2),
                            ]),

                        // ------------------ PWA Tab ------------------
                        Tabs\Tab::make('PWA')
                            ->icon('heroicon-m-device-phone-mobile')
                            ->schema([
                                Section::make()->schema([
                                    Toggle::make('enable_pwa')->label('Enable')->live()->columnSpanFull(),
                                    FileUpload::make('pwa_icon')->label('PWA Icon')->hintIcon('heroicon-m-question-mark-circle', tooltip: '512x512 px')->maxSize(10240)->image()->directory('settings')->moveFiles()->hidden(fn(Get $get) => !$get('enable_pwa')),
                                ])->columns(2),
                            ]),

                        // ------------------ Topup Server Tab ------------------
                        Tabs\Tab::make('Topup Server')
                            ->icon('heroicon-m-server')
                            ->visible(fn(): bool => gs()->enable_auto_topup)
                            ->schema([
                                Section::make()
                                    ->schema([
                                        Select::make('topup_provider')
                                            ->label('Topup Provider')
                                            ->options(TopupProvider::OPTIONS)
                                            ->columnSpanFull(),
                                        TextInput::make('free_fire_server_url')
                                            ->label('Server URL')
                                            ->hidden(fn(Get $get): bool => $get('provider') === TopupProvider::FREEFIRE),
                                        TextInput::make('free_fire_server_api_key')
                                            ->label('API KEY')
                                            ->hidden(fn(Get $get): bool => $get('provider') === TopupProvider::FREEFIRE),
                                    ])->columns(2),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->persistTabInQueryString(),
            ]);
    }

    protected function beforeSave(): void
    {
        $data = $this->form->getState();
        setEnvValues([
            'APP_NAME'             => $data['site_name'],
            'GOOGLE_CLIENT_ID'     => $data['google_client_id'],
            'GOOGLE_CLIENT_SECRET' => $data['google_client_secret'],
            'MAIL_FROM_ADDRESS'    => $data['smtp_from_address'],
            'MAIL_HOST'            => $data['smtp_host'],
            'MAIL_PORT'            => $data['smtp_port'],
            'MAIL_USERNAME'        => $data['smtp_username'],
            'MAIL_PASSWORD'        => $data['smtp_password'],
        ]);
    }

    protected function afterSave(): void
    {
        try {
            if (config('app.url') !== request()->root()) {
                setEnvValue('APP_URL', request()->root());
            }
        } catch (\Exception $e) {
        }

        try {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
        } catch (\Exception $e) {
        }
    }
}