<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public $site_name;
    public $site_title;
    public $home_title;
    public int $paginate_per_page;
    public $logo;
    public $favicon;
    public $add_money_video_link;
    public $backup_code_video_link;
    public $tutorial_video_link;
    public $google_client_id;
    public $google_client_secret;
    public $header_tags;
    public $footer_js;

    public bool $wallet;

    public $smtp_from_address;
    public $smtp_host;
    public $smtp_port;
    public $smtp_username;
    public $smtp_password;
    public $telegram_bot_token;
    public $telegram_chat_id;

    public $fentaspay_brand_key;
    public $fentaspay_url;
    public int $fentaspay_min_amount;
    public int $fentaspay_max_amount;

    public $facebook_link;
    public $youtube_link;
    public $messenger_link;
    public $whatsapp_number;
    public $support_number;
    public $email_address;
    public $support_time;

    public bool $background_image;
    public bool $footer_menu;
    public bool $enable_latest_order = true;

    public $theme_color;
    public $logo_color;
    public $background_color;
    public $font_color;
    public $navigation_background_color;
    public $navigation_font_color;
    public $footer_color;
    public $footer_font_color;
    public $content_box_color;

    public $notice_background_color;
    public $notice_font_color;

// 🏷️ প্রোডাক্ট/ফ্ল্যাশ-সেল ব্যাজের ব্যাকগ্রাউন্ড কালার
    public $badge_background_color;

    public $seo_description;
    public $seo_keywords;
    public $fb_og_image;
    public $twitter_og_image;

    public bool $enable_notice;
    public $notice_title;
    public $notice_content;

    // ========================================================
    // ЁЯФе Support Buttons (Telegram / Group / WhatsApp) рж╕рзЗржЯрж┐ржВрж╕
    // ========================================================
    public bool $enable_support_buttons = true;
    public bool $enable_support_telegram = true;
    public bool $enable_support_group = true;
    public bool $enable_support_whatsapp = true;

    // ========================================================
    // ЁЯФе Latest Orders Bottom Banner (Image + Optional Link)
    // ========================================================
    public bool $enable_orders_banner = false;
    public $orders_banner_image;
    public $orders_banner_link;

    public $base_currency;
    public $currency_symbol;

    public bool $enable_pwa;
    public $pwa_icon;

    public bool $enable_uid_checker;

    public bool $enable_auto_topup;

    public $topup_provider;
    public $free_fire_server_url;
    public $free_fire_server_api_key;

    public $version;

    // ========================================================
    // ЁЯФе ржлрзНрж▓рзНржпрж╛рж╢ рж╕рзЗрж▓рзЗрж░ ржирждрзБржи рж╕рзЗржЯрж┐ржВрж╕ (ржХрзНрж░рзНржпрж╛рж╢ ржкрзНрж░рзЛржЯрзЗржХрж╢ржирж╕рж╣ ржпрзБржХрзНржд ржХрж░рж╛ рж╣рж▓рзЛ)
    // ========================================================
    public bool $flash_active = false;
    public $flash_title = '';
    public $flash_price = '';
    public $flash_link = '';
    public $flash_image = '';
    public $flash_end_time = '';

    // ========================================================
    // 🎁 Referral & Earn System সেটিংস
    // ========================================================
    public bool $enable_referral_system = true;
    public $referrer_bonus_coin;
    public $new_user_bonus_coin;

    public bool $enable_coin_convert = true;
    public $coin_convert_coin_amount;
    public $coin_convert_money_amount;
    public $min_coin_to_convert;

    public static function group(): string
    {
        return 'general';
    }
}
