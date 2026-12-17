@extends('layouts.app')

@section('title')
    {{ $settings->home_title }}
@endsection

@section('content')
<div>
    <div class="p-2">
 
    @if ($settings->enable_notice)
        <div class="notice-container container m-auto px-1">
            <div class="d-flex align-items-center position-relative shadow-sm" style="background: {{ $settings->notice_background_color ?? '#ffffff' }}; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; height: 42px; margin-bottom: 15px;">
                
                <!-- Notice Label -->
                <div class="d-flex align-items-center justify-content-center text-white px-3 text-uppercase" style="background-color: var(--theme-color, #7026e5); height: 100%; font-weight: 600; font-size: 12px; letter-spacing: 0.5px; flex-shrink: 0;">
                    <span class="blinking-dot me-2" style="width: 8px; height: 8px; background-color: #fff; border-radius: 50%; display: inline-block; box-shadow: 0 0 4px rgba(255,255,255,0.8);"></span>
                    {{ $settings->notice_title ?? 'NOTICE' }}
                </div>

                <!-- Marquee Text -->
                <div class="flex-grow-1 overflow-hidden px-2" style="white-space: nowrap; font-size: 14px; color: {{ $settings->notice_font_color ?? '#333' }}; font-weight: 500;">
                    <marquee behavior="scroll" direction="left" scrollamount="5" style="vertical-align: middle; margin-top: 3px;" onmouseover="this.stop();" onmouseout="this.start();">
                        {{ $settings->notice_content }}
                    </marquee>
                </div>

                <!-- Close Button -->
                <div class="px-2 d-flex align-items-center justify-content-center" style="background: transparent; z-index: 1;">
                    <button type="button" onclick="this.closest('.notice-container').style.display='none';" aria-label="Close" style="background-color: var(--theme-color, #7026e5); color: white; border: none; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== IMAGE SLIDER START ==================== --}}
    @if (count($sliders) > 0)
        <section class="container m-auto px-1">
            <section class="carousel my-3" dir="ltr" aria-label="Gallery" tabindex="0" style="margin-bottom:10px !important;">
                <div class="carousel__viewport">
                    <ol class="carousel__track" style="transform: translateX(0px); transition: all 0ms ease 0s;">
                        @foreach ($sliders as $slider)
                        <li class="carousel__slide">
                            <div class="carousel__item">
                                @isset($slider->url)
                                 <a href="{{ $slider->url }}" target="_blank">
                                  <img src="{{ $slider->image_url }}" class="rounded-md w-100" style="object-fit: cover; aspect-ratio: 16/7; display: block;">
                                </a>
                                @else
                                  <img src="{{ $slider->image_url }}" class="rounded-md w-100" style="object-fit: cover; aspect-ratio: 16/7; display: block;">
                                @endisset
                            </div>
                        </li>
                        @endforeach
                    </ol>
                </div>

                <ol class="carousel__pagination">
                    @for($i = 1; $i <= count($sliders); $i++)
                        <li class="carousel__pagination-item">
                            <button type="button" class="carousel__pagination-button {{ $i == 1 ? 'carousel__pagination-button--active' : '' }}" aria-label="Navigate to slide {{ $i }}"></button>
                        </li>
                    @endfor
                </ol>
            </section>
        </section>
    @endif
    {{-- ==================== IMAGE SLIDER END ==================== --}}

    {{-- ==================== SOCIAL ACTION BUTTONS ==================== --}}
    @if ($settings->enable_support_buttons)
        @php
            // কতগুলো বাটন enable আছে তার উপর ভিত্তি করে column width বসানো হচ্ছে,
            // যাতে ২টা বা ১টা বাটন enable থাকলেও লেআউট সুন্দর দেখায়।
            $enabledButtonsCount = collect([
                $settings->enable_support_telegram,
                $settings->enable_support_group,
                $settings->enable_support_whatsapp,
            ])->filter()->count();

            $colClass = match ($enabledButtonsCount) {
                1 => 'col-12',
                2 => 'col-6',
                default => 'col-4',
            };
        @endphp

        @if ($enabledButtonsCount > 0)
        <div class="container my-3 m-auto px-1">
            <div class="row g-2 px-1">
                {{-- Support Telegram --}}
                @if ($settings->enable_support_telegram)
                <div class="{{ $colClass }}">
                    <a href="https://t.me/astrixbd" target="_blank" class="d-flex align-items-center justify-content-center text-white py-2 px-1 text-decoration-none shadow-sm rounded-3 transition-all" style="background: #4B38D0; font-family: sans-serif; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div class="me-1 bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 26px; height: 26px; min-width: 26px;">
                            <i class="fab fa-telegram-plane" style="color: #4B38D0; font-size: 14px;"></i>
                        </div>
                        <div class="text-start" style="line-height: 1.1;">
                            <span class="d-block text-uppercase fw-bold" style="font-size: 8px; opacity: 0.8; letter-spacing: 0.3px;">Support</span>
                            <span class="fw-bold" style="font-size: 11px;">Telegram</span>
                        </div>
                    </a>
                </div>
                @endif

                {{-- Join Group --}}
                @if ($settings->enable_support_group)
                <div class="{{ $colClass }}">
                    <a href="https://t.me/astrixbd" target="_blank" class="d-flex align-items-center justify-content-center text-white py-2 px-1 text-decoration-none shadow-sm rounded-3 transition-all" style="background: #4B38D0; font-family: sans-serif; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div class="me-1 bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 26px; height: 26px; min-width: 26px;">
                            <i class="fas fa-users" style="color: #4B38D0; font-size: 12px;"></i>
                        </div>
                        <div class="text-start" style="line-height: 1.1;">
                            <span class="d-block text-uppercase fw-bold" style="font-size: 8px; opacity: 0.8; letter-spacing: 0.3px;">Group</span>
                            <span class="fw-bold" style="font-size: 11px;">Join Group</span>
                        </div>
                    </a>
                </div>
                @endif

                {{-- Support WhatsApp --}}
                @if ($settings->enable_support_whatsapp)
                <div class="{{ $colClass }}">
                    <a href="https://wa.me/+8801625020024" target="_blank" class="d-flex align-items-center justify-content-center text-white py-2 px-1 text-decoration-none shadow-sm rounded-3 transition-all" style="background: #4B38D0; font-family: sans-serif; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div class="me-1 bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 26px; height: 26px; min-width: 26px;">
                            <i class="fab fa-whatsapp" style="color: #4B38D0; font-size: 15px;"></i>
                        </div>
                        <div class="text-start" style="line-height: 1.1;">
                            <span class="d-block text-uppercase fw-bold" style="font-size: 8px; opacity: 0.8; letter-spacing: 0.3px;">Support</span>
                            <span class="fw-bold" style="font-size: 11px;">WhatsApp</span>
                        </div>
                    </a>
                </div>
                @endif
            </div>
        </div>
        @endif
    @endif

    {{-- ==================== FLASH SALE START (DESIGN FROM #1) ==================== --}}
    @if(isset($flashSaleItems) && count($flashSaleItems) > 0)
    <style>
        .flash-sale-section {
            max-width: 1100px;
            margin: 16px auto;
            padding: 0 12px;
        }
        .flash-sale-title {
            font-size: 20px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #1a1a1a;
        }
        .flash-sale-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.03);
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            overflow: hidden;
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .flash-sale-card:hover { 
            box-shadow: 0 6px 22px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        
        .flash-sale-main {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
        }
        
        .flash-sale-img-wrap {
            width: 110px;
            height: 110px;
            min-width: 110px;
            position: relative;
            flex-shrink: 0;
        }
        .flash-sale-img {
            width: 100%;
            height: 100%;
            border-radius: 16px;
            object-fit: cover;
            display: block;
        }
        
        {{-- #2: Badge background color now uses settings --}}
        .flash-sale-badge {
            position: absolute;
            top: 0;
            left: 0;
            background: {{ $settings->badge_background_color ?? 'var(--theme-color, #e02424)' }};
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 12px 0 12px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 2; /* ফ্ল্যাশ সেল ব্যাজের z-index কমানো হয়েছে */
        }
        
        .flash-sale-info { 
            flex: 1; 
            min-width: 0; 
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .flash-sale-info .fs-tag {
            font-size: 12px;
            color: #999;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
            text-transform: lowercase;
        }
        .flash-sale-info .fs-name {
            font-size: 22px;
            font-weight: 800;
            color: #000;
            line-height: 1.2;
        }
        .flash-sale-info .fs-package {
            font-size: 15px;
            color: #666;
            font-weight: 400;
        }
        .flash-sale-info .fs-prices {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 4px;
        }
        .fs-offer-price {
            font-size: 20px;
            font-weight: 800;
            color: var(--theme-color, #e02424);
        }
        .fs-regular-price {
            font-size: 15px;
            color: #aaa;
            text-decoration: line-through;
            font-weight: 500;
        }
        
        .flash-sale-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-left: 10px;
        }
        .fs-buy-btn {
            background: var(--theme-color, #e02424);
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            white-space: nowrap;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        
        .flash-sale-footer {
            border-top: 1px dashed #e5e7eb;
            padding: 12px 16px;
            background-color: #fff;
        }
        .fs-img-countdown {
            color: #e02424;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        @media (max-width: 600px) {
            .flash-sale-main { gap: 12px; padding: 12px; }
            .flash-sale-img-wrap { width: 85px; height: 85px; min-width: 85px; }
            .flash-sale-img { border-radius: 12px; }
            .flash-sale-info .fs-name { font-size: 17px; }
            .flash-sale-info .fs-package { font-size: 13px; }
            .fs-offer-price { font-size: 16px; }
            .fs-regular-price { font-size: 13px; }
            .fs-buy-btn { padding: 8px 16px; font-size: 11px; }
            .flash-sale-footer { padding: 10px 12px; }
            .fs-img-countdown { font-size: 13px; }
        }
    </style>

    <section class="flash-sale-section">
        <div class="flash-sale-title" style="display:flex; align-items:center; justify-content:center; gap:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="var(--theme-color, #e02424)">
                <path d="M13 2L4.09 12.97A1 1 0 005 14.5h6.5L11 22l8.91-10.97A1 1 0 0019 9.5H12.5L13 2z"/>
            </svg>
            FLASH SALE
        </div>
        @foreach($flashSaleItems as $item)
        @php $flashProduct = $item->product; @endphp
        <a href="{{ $flashProduct->hasActiveLink() ? $flashProduct->external_link : route('topup', ['slug' => $flashProduct->slug]) }}" class="flash-sale-card" id="flash-card-{{ $item->id }}">
            <div class="flash-sale-main">
                <div class="flash-sale-img-wrap">
                    <img src="{{ $flashProduct->image_url }}" alt="{{ $flashProduct->title }}" class="flash-sale-img">
                    <span class="flash-sale-badge">{{ $flashProduct->badge_text ?? 'HOT' }}</span>
                </div>
                
                <div class="flash-sale-info">
                    <div class="fs-tag">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="var(--theme-color, #e02424)">
                            <path d="M13 2L4.09 12.97A1 1 0 005 14.5h6.5L11 22l8.91-10.97A1 1 0 0019 9.5H12.5L13 2z"/>
                        </svg>
                        flash sale
                    </div>
                    <div class="fs-name">{{ $flashProduct->title }}</div>
                    <div class="fs-package">{{ $item->variation->title ?? '' }}</div>
                    <div class="fs-prices">
                        <span class="fs-offer-price">৳{{ number_format($item->offer_price, 2) }}</span>
                        @if(!empty($item->discount_price) && $item->discount_price > $item->offer_price)
                        <span class="fs-regular-price">৳{{ number_format($item->discount_price, 2) }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="flash-sale-right">
                    <span class="fs-buy-btn">BUY NOW</span>
                </div>
            </div>

            @if($item->ends_at)
            <div class="flash-sale-footer">
                <div class="fs-img-countdown">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e02424" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>Ends in: <span class="countdown-timer" id="flash-timer-{{ $item->id }}" data-end="{{ $item->ends_at->toIso8601String() }}" data-card="flash-card-{{ $item->id }}">Calculating...</span></span>
                </div>
            </div>
            @endif
        </a>
        @endforeach
    </section>
    @endif
    {{-- ==================== FLASH SALE END ==================== --}}

    {{-- ==================== PRODUCTS LIST START ==================== --}}
    @foreach ($categories as $categorie)
    <section class="my-3 px-2" id="topup">
        <div class="container mx-auto">
            <div class="text-center">
                <div class="flex items-center justify-center px-4 mt-1 md:mt-2 pb-4">
                    <h3 class="text-2xl sm:text-3xl text-center font-primary font-bold mx-4 text-secondary-900" style="position: relative; padding-bottom: 8px;">
                        {{ $categorie->title }}
                        <span style="position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 50px; height: 3px; background-color: var(--theme-color, #e02424); border-radius: 2px;"></span>
                    </h3>
                </div>
            </div>

            <div class="pb-3 md:pb-10 mt-3">
                <div class="md:py-5 md:px-0 grid md:grid-cols-6 sm:grid-cols-4 grid-cols-3 md:gap-8 gap-3">
                @foreach ($products->where('categorie_id', $categorie->id) as $product)
                    
                    <!-- 👑 Apex Topup Style Product Box -->
                    <div style="background: #ffffff; border: 1px solid #eaeaea; border-bottom: 2px solid var(--theme-color, #e02424); border-radius: 12px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.03); display: flex; flex-direction: column; height: 100%; transition: transform 0.22s, box-shadow 0.22s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.08)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 10px rgba(0,0,0,0.03)'">
                        <a href="{{ $product->hasActiveLink() ? $product->external_link : route('topup', ['slug' => $product->slug]) }}" style="text-decoration: none; display: flex; flex-direction: column; height: 100%;">
                            
                            <!-- Image Section with Absolute Badge Positioning -->
                            <div style="position: relative; width: 100%; background: #fafafa; aspect-ratio: 1/1; overflow: hidden;">
                                
                                {{-- 🏷️ Product Badge: প্রতিটি প্রোডাক্টের নিজস্ব badge_enabled ও badge_bg_color অনুযায়ী দেখানো হয় --}}
                                {{-- z-index: 3 দেওয়া হয়েছে যাতে ট্রান্সপারেন্ট হেডার ও সাইড ড্রয়ারের উপরে না দেখা যায় --}}
                                @if(!empty($product->badge_text) && $product->badge_enabled)
                                    <span style="position: absolute; top: 0; left: 0; background: {{ $product->badge_bg_color ?? $settings->badge_background_color ?? 'var(--theme-color, #e02424)' }}; color: #fff; font-size: 8px; padding: 3px 8px; border-bottom-right-radius: 10px; font-weight: 800; z-index: 3; text-transform: uppercase; letter-spacing: 0.3px; font-family: sans-serif; box-shadow: 1px 1px 4px rgba(0,0,0,0.15);">
                                        {{ $product->badge_text }}
                                    </span>
                                @endif

                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                                </div>
                            </div>

                            <!-- Separate White Footer Title Box -->
                            <div style="padding: 11px 6px; background: #ffffff; border-top: 1px solid #f5f5f5; flex-grow: 1; display: flex; align-items: center; justify-content: center;">
                                <h1 class="capitalize" style="font-size: 11px; text-align: center; font-weight: 600; color: #2d3748; margin: 0; line-height: 1.35; font-family: sans-serif; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $product->title }}
                                </h1>
                            </div>
                        </a>
                    </div>

                @endforeach
                </div>
            </div>
        </div>
    </section>
    @endforeach
    {{-- ==================== PRODUCTS LIST END ==================== --}}
            
    {{-- ==================== LATEST ORDERS START ==================== --}}
    @if ($settings->enable_latest_order)
    <style>
        .ro-container {
            max-width: 1100px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 40px rgba(75, 56, 208, 0.08); /* Updated Color */
            border: 1px solid rgba(75, 56, 208, 0.05); /* Updated Color */
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        /* Header Styles */
        .ro-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .ro-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .ro-icon-box {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #6250DF, #4B38D0); /* Updated Color Gradient */
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            box-shadow: 0 4px 15px rgba(75, 56, 208, 0.25); /* Updated Color */
        }

        .ro-title-wrapper {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .ro-title {
            font-size: 20px;
            font-weight: 800;
            color: #111827;
            margin: 0;
            line-height: 1.2;
        }

        .ro-live-status {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #4B38D0; /* Updated Color */
        }

        .ro-dot {
            width: 8px;
            height: 8px;
            background-color: #4B38D0; /* Updated Color */
            border-radius: 50%;
            animation: ro-pulse 1.5s infinite;
        }

        .ro-heartbeat {
            margin-left: 4px;
            opacity: 0.8;
        }

        .ro-refresh-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #fff;
            border: 1.5px solid #eceaff; /* Updated Hover Border Color */
            color: #4B38D0; /* Updated Color */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(75, 56, 208, 0.1); /* Updated Color */
            outline: none;
        }

        .ro-refresh-btn:hover {
            background: #eceaff; /* Updated Hover BG Color */
            border-color: #4B38D0; /* Updated Color */
        }

        .ro-refresh-btn.spinning i {
            animation: ro-spin 0.6s linear infinite;
        }

        .ro-divider {
            height: 3px;
            width: 35%;
            background: linear-gradient(90deg, #4B38D0 0%, transparent 100%); /* Updated Color Gradient */
            border-radius: 2px;
            margin-bottom: 20px;
        }

        /* Order List Styles */
        .ro-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .ro-item {
            background: #fafafa;
            border-radius: 14px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .ro-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            background: #ffffff;
        }

        .ro-avatar-wrapper {
            position: relative;
            margin-right: 14px;
            flex-shrink: 0;
        }

        .ro-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #374151;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            text-transform: uppercase;
            overflow: hidden;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .ro-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ro-status-dot {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            border: 2px solid #ffffff;
        }

        .ro-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 3px;
        }

        .ro-name {
            font-size: 15.5px;
            font-weight: 700;
            color: #111827;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.2;
        }

        .ro-meta {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .ro-price {
            font-weight: 600;
        }

        .ro-badge {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            white-space: nowrap;
        }

        /* Status Variations */
        .ro-badge.done { background: #dcfce7; color: #16a34a; }
        .ro-badge.progress { background: #fef3c7; color: #d97706; }
        .ro-badge.pending { background: #fef08a; color: #854d0e; }
        .ro-badge.cancelled { background: #fee2e2; color: #dc2626; }
        .ro-badge.default { background: #f3f4f6; color: #4b5563; }

        .ro-status-dot.done { background: #16a34a; }
        .ro-status-dot.progress { background: #d97706; }
        .ro-status-dot.pending { background: #eab308; }
        .ro-status-dot.cancelled { background: #dc2626; }
        .ro-status-dot.default { background: #6b7280; }

        /* Animations */
        @keyframes ro-pulse {
            0% { box-shadow: 0 0 0 0 rgba(75, 56, 208, 0.5); }
            70% { box-shadow: 0 0 0 6px rgba(75, 56, 208, 0); }
            100% { box-shadow: 0 0 0 0 rgba(75, 56, 208, 0); }
        }
        
        @keyframes ro-spin {
            100% { transform: rotate(360deg); }
        }

        /* Responsive Settings */
        @media (max-width: 600px) {
            .ro-container { margin: 15px 12px; padding: 16px; border-radius: 16px; }
            .ro-icon-box { width: 44px; height: 44px; font-size: 18px; border-radius: 12px; }
            .ro-title { font-size: 18px; }
            .ro-refresh-btn { width: 38px; height: 38px; font-size: 16px; }
            .ro-item { padding: 10px 12px; }
            .ro-avatar { width: 42px; height: 42px; font-size: 16px; }
            .ro-name { font-size: 14px; }
            .ro-meta { font-size: 12px; }
            .ro-badge { padding: 5px 10px; font-size: 11px; }
            .ro-divider { width: 50%; }
        }
        @media (max-width: 380px) {
            .ro-meta { flex-direction: column; align-items: flex-start; gap: 0; }
        }
    </style>

    <section class="ro-container" id="recent-orders-section">
        
        <!-- Header -->
        <div class="ro-header">
            <div class="ro-header-left">
                <div class="ro-icon-box">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="ro-title-wrapper">
                    <h2 class="ro-title">Recent Orders</h2>
                    <div class="ro-live-status">
                        <span class="ro-dot"></span> Live 
                        <svg class="ro-heartbeat" width="28" height="14" viewBox="0 0 28 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 7h4l2.5-5 4 10 3-8 2 3h10" stroke="#4B38D0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <button class="ro-refresh-btn" id="ro-refresh-btn" onclick="refreshRecentOrders()" aria-label="Refresh Orders">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>

        <div class="ro-divider"></div>

        <!-- Orders List -->
        <div class="ro-list" id="ro-orders-list">
            @foreach ($orders->take(5) as $index => $order)
                @php
                    // Status Mapping logic
                    $statusClass = 'default';
                    $statusText = ucfirst($order->status);
                    $statusIcon = 'fas fa-info-circle';
                    
                    if($order->status == 'completed') {
                        $statusClass = 'done';
                        $statusText = 'Done';
                        $statusIcon = 'fas fa-check-circle';
                    } elseif($order->status == 'processing' || $order->status == 'pending') {
                        $statusClass = 'progress';
                        $statusText = 'In Progress';
                        $statusIcon = 'fas fa-hourglass-half';
                        if($order->status == 'pending') {
                            $statusClass = 'pending';
                            $statusText = 'Pending';
                        }
                    } elseif($order->status == 'cancelled') {
                        $statusClass = 'cancelled';
                        $statusText = 'Cancelled';
                        $statusIcon = 'fas fa-times-circle';
                    }
                @endphp

                <div class="ro-item">
                    <!-- Avatar Area -->
                    <div class="ro-avatar-wrapper">
                        <div class="ro-avatar" style="background-color: {{ ['#374151', '#1f2937', '#111827', '#4b5563'][$index % 4] }};">
                            @if($order->user->google_profile_picture)
                                <img src="{{ $order->user->google_profile_picture }}" alt="user" loading="lazy">
                            @else
                                {{ mb_strtoupper(mb_substr($order->user->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="ro-status-dot {{ $statusClass }}"></div>
                    </div>

                    <!-- Details Area -->
                    <div class="ro-info">
                        <div class="ro-name">{{ $order->user->name }}</div>
                        <div class="ro-meta">
                            <span>{{ $order->variation->title ?? 'Deleted Product' }}</span>
                            <span class="ro-price">৳{{ $order->amount }}</span>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="ro-badge {{ $statusClass }}">
                        <i class="{{ $statusIcon }}"></i> {{ $statusText }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- AJAX Refresh Script -->
    <script>
        function refreshRecentOrders() {
            const btn = document.getElementById('ro-refresh-btn');
            const listContainer = document.getElementById('ro-orders-list');
            
            // Add spinning animation
            if(btn) btn.classList.add('spinning');
            if(listContainer) listContainer.style.opacity = '0.5';

            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.getElementById('ro-orders-list');
                
                if (newContent && listContainer) {
                    listContainer.innerHTML = newContent.innerHTML;
                }
            })
            .catch(error => console.error('Refresh Error:', error))
            .finally(() => {
                // Remove spinning animation
                if(btn) btn.classList.remove('spinning');
                if(listContainer) listContainer.style.opacity = '1';
            });
        }
    </script>
    @endif
    {{-- ==================== LATEST ORDERS END ==================== --}}

    {{-- ==================== ORDERS BOTTOM BANNER START ==================== --}}
    @if ($settings->enable_orders_banner && !empty($settings->orders_banner_image))
        <section class="container m-auto px-1 my-3">
            @if (!empty($settings->orders_banner_link))
                <a href="{{ $settings->orders_banner_link }}" target="_blank" style="display: block;">
                    <img src="{{ get_image($settings->orders_banner_image) }}" alt="Banner" class="rounded-md w-100" style="object-fit: cover; aspect-ratio: 16/9; display: block;">
                </a>
            @else
                <img src="{{ get_image($settings->orders_banner_image) }}" alt="Banner" class="rounded-md w-100" style="object-fit: cover; aspect-ratio: 16/9; display: block;">
            @endif
        </section>
    @endif
    {{-- ==================== ORDERS BOTTOM BANNER END ==================== --}}

    <script src="{{ asset('assets/template/js/slider.js') }}?1879"></script>

    @if(isset($flashSaleItems) && $flashSaleItems->whereNotNull('ends_at')->count() > 0)
    <script>
        (function () {
            var timerEls = document.querySelectorAll('.countdown-timer[data-end]');

            function tick() {
                var now = new Date().getTime();
                var stillRunning = false;

                timerEls.forEach(function (el) {
                    var targetDate = new Date(el.getAttribute('data-end')).getTime();
                    var timeLeft = targetDate - now;

                    if (timeLeft <= 0) {
                        el.textContent = 'Expired';
                        var cardId = el.getAttribute('data-card');
                        var cardEl = cardId ? document.getElementById(cardId) : null;
                        if (cardEl) {
                            cardEl.style.opacity = '0.5';
                        }
                        return;
                    }

                    stillRunning = true;

                    var days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
                    var hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

                    if (hours < 10) hours = "0" + hours;
                    if (minutes < 10) minutes = "0" + minutes;
                    if (seconds < 10) seconds = "0" + seconds;

                    el.innerHTML = (days > 0 ? days + 'd ' : '') + hours + ":" + minutes + ":" + seconds;
                });

                if (!stillRunning) {
                    clearInterval(timerInterval);
                }
            }

            tick();
            var timerInterval = setInterval(tick, 1000);
        })();
    </script>
    @endif
    
</div>
</div>
@endsection

@push('script')
    @include('scripts.popup')
@endpush

@push('style')
    <style>
        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0.3; }
            100% { opacity: 1; }
        }
        .blinking-dot {
            animation: blink 1.5s infinite ease-in-out;
        }
    </style>
@endpush