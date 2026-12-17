@extends('layouts.app')

@section('title')
{{ $product->title }} {{ __('-') }} {{ $settings->site_title }}
@endsection

@section('content')

@php
    try {
        // অতিরিক্ত ভিআইপি প্রগ্রেস লজিক রিমুভ করা হয়েছে
    } catch (\Exception $e) {
        // 
    }
@endphp

<style>
    /* Clean Poppins Font & Flat Design Styles */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

    :root {
        --theme-color: {{ $settings->theme_color ?? '#800000' }}; 
        --theme-hover: {{ $settings->theme_hover_color ?? '#600000' }};
    }

    .checkout_page { 
        font-family: 'Poppins', sans-serif;
        background-color: #f4f6f9; 
        padding: 30px 0;
    }
    
    .checkout_page *:not(i) {
        font-family: 'Poppins', sans-serif;
    }

    .container-custom {
        max-width: 1050px; 
        margin: 0 auto;
        padding: 0 15px;
    }

    .c-card {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin-bottom: 20px;
    }

    .c-card-body {
        padding: 15px 20px;
    }

    /* Product Header Wrap */
    .product-header-wrap {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 10px 20px !important; 
    }

    .product-header-wrap img {
        width: 75px; 
        height: 75px;
        border-radius: 6px;
        border: 1px solid #dee2e6;
        object-fit: cover;
    }

    .product-header-wrap h1 {
        font-size: 18px;
        font-weight: 600;
        color: #212529;
        margin: 0 0 2px 0;
    }

    .product-header-wrap p {
        font-size: 13px;
        color: #6c757d;
        margin: 0;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    @media (min-width: 992px) {
        .checkout-grid {
            grid-template-columns: 1.5fr 1fr; 
            align-items: start;
        }
    }

    .step-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
        width: 100%;
    }

    .step-title-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .step-circle {
        background: var(--theme-color);
        color: #fff;
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: bold;
        font-size: 12px;
    }

    .step-title-left h2 {
        font-weight: 700;
        color: var(--theme-color);
        font-size: 15px;
        margin: 0;
    }

    /* Variation Item Card Grid Style */
    .variation_grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    @media (max-width: 768px) {
        .variation_grid { grid-template-columns: repeat(2, 1fr); }
    }

    .variation_list {
        position: relative;
        border: 1px solid #dee2e6 !important;
        border-radius: 4px !important;
        padding: 12px 5px !important;
        text-align: center;
        background: #fff !important;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 70px;
        transition: 0.2s;
        width: 100%;
    }

    .variation_list.active {
        border-color: var(--theme-color) !important;
        background-color: #fff !important;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .var-title {
        font-size: 13px;
        font-weight: 600;
        color: #000000; 
        margin-bottom: 4px;
    }

    .var-price {
        font-size: 12px;
        font-weight: 600;
        color: var(--theme-color);
    }

    /* --- GLASS MORPHISM BLUR FOR STOCK OUT --- */
    .variation_list.stockout {
        cursor: not-allowed !important;
        background: rgba(255, 255, 255, 0.4) !important;
        border: 1px solid rgba(220, 53, 69, 0.2) !important;
        backdrop-filter: blur(5px) !important;
        -webkit-backdrop-filter: blur(5px) !important;
        box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.5);
    }

    .variation_list.stockout .var-title,
    .variation_list.stockout .var-price {
        filter: blur(1.5px);
        opacity: 0.6;
    }

    .stock-out-badge {
        background: rgba(220, 53, 69, 0.9);
        color: #fff;
        font-size: 9px;
        padding: 3px 8px;
        border-radius: 20px;
        font-weight: bold;
        position: absolute;
        z-index: 5;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .input-label {
        font-size: 13px;
        font-weight: 600;
        color: #212529;
        display: block;
        margin-bottom: 6px;
    }

    .uid-input, .form-input-dd {
        width: 100%;
        background-color: #fff !important;
        border: 1px solid #a4c2f4 !important;
        border-radius: 4px !important;
        padding: 8px 12px !important;
        font-size: 13px;
        color: #495057;
        box-sizing: border-box;
    }

    .uid-input:focus, .form-input-dd:focus {
        outline: none;
        border-color: #80bdff !important;
    }

    .uid-checkBtn {
        background-color: var(--theme-color);
        color: white;
        padding: 10px;
        text-align: center;
        width: 100%;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        margin-top: 8px;
        transition: 0.3s;
    }

    .uid-checkBtn:hover { background-color: var(--theme-hover); }

    .btn-custom {
        background: var(--theme-color) !important;
        color: white !important;
        width: 100%;
        padding: 8px;
        border-radius: 4px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-custom:hover { background: var(--theme-hover) !important; }
    .btn-custom:disabled { opacity: 0.6; cursor: not-allowed; background: #6c757d !important; }

    /* Payment UI Design */
    .payment-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .pm_list label {
        border: 1px solid #dee2e6 !important;
        border-radius: 4px !important;
        padding: 10px !important;
        cursor: pointer;
        display: block;
        text-align: center;
        background: #f8f9fa;
        position: relative;
        overflow: hidden;
        margin: 0;
    }

    .pm-check-icon {
        display: none;
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 0;
        border-top: 25px solid var(--theme-color);
        border-right: 25px solid transparent;
        z-index: 1;
    }

    .pm-check-icon i {
        position: absolute;
        top: -23px;
        left: 3px;
        color: white;
        font-size: 10px;
    }

    .pm_list input:checked + label {
        border-color: #adb5bd !important;
        background-color: #fff;
    }

    .pm_list input:checked + label .pm-check-icon { display: block; }

    .small-info-text {
        font-size: 12px;
        color: #6c757d;
        margin-top: 15px;
        margin-bottom: 5px;
    }
    
    .small-info-text i {
        margin-right: 4px;
        color: var(--theme-color);
    }

    .small-info-text .amount-part b, .small-info-text .balance-part b {
        color: var(--theme-color);
    }

    .rules-card { margin-top: 10px; }
    .rules-header { font-size: 14px; font-weight: 600; color: #495057; margin-bottom: 10px; }
    .rules-body { font-size: 13px; color: #495057; line-height: 1.8; }

    /* ==================== PREMIUM BOX STYLES ==================== */
    .premium-lock-container {
        position: relative;
        border: 1px solid var(--theme-color, #9333ea);
        border-radius: 12px;
        background-color: #fdfafc;
        margin-bottom: 24px;
        margin-top: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        z-index: 3;
    }
    
    .premium-badge {
        position: absolute;
        top: -14px;
        right: 20px;
        background: linear-gradient(90deg, #4f7336 0%, #8b133e 100%);
        color: white;
        padding: 4px 16px;
        border-radius: 20px;
        border: 1.5px solid #facc15;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 6px;
        z-index: 4;
    }
    
    .premium-card-header {
        background-color: var(--theme-color, #9333ea);
        color: white;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-top-left-radius: 11px;
        border-top-right-radius: 11px;
    }

    .premium-card-body {
        padding: 20px;
        position: relative;
        overflow: hidden;
    }

    .premium-card-body::after {
        content: ''; 
        position: absolute; 
        top: 10%; 
        right: -60px; 
        width: 180px; 
        height: 180px; 
        background-color: #fef08a; 
        opacity: 0.3; 
        border-radius: 50%; 
        z-index: 0;
    }

    .premium-main-text {
        color: #4b5563; 
        font-size: 14px; 
        margin-bottom: 15px; 
        position: relative; 
        z-index: 1; 
        line-height: 1.5;
    }

    .premium-amount-badge {
        background-color: #ffedd5; 
        color: #ea580c; 
        padding: 2px 8px; 
        border-radius: 6px; 
        font-weight: 700; 
        font-size: 14px;
    }

    .premium-stats-grid {
        display: grid; 
        grid-template-columns: 1fr 1fr; 
        gap: 15px; 
        margin-bottom: 15px; 
        position: relative; 
        z-index: 1;
    }

    .premium-stat-box {
        background: #ffffff; 
        border: 1px solid #fce7f3; 
        border-radius: 8px; 
        padding: 12px 15px; 
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }

    .stat-label { 
        font-size: 12px; 
        color: #d97706; 
        margin-bottom: 4px; 
        font-weight: 500; 
    }
    .stat-value-spent { 
        font-size: 20px; 
        font-weight: 700; 
        color: #16a34a; 
    }
    .stat-value-target { 
        font-size: 20px; 
        font-weight: 700; 
        color: #ea580c; 
    }

    .premium-progress-wrapper { 
        position: relative; 
        z-index: 1; 
        margin-bottom: 15px; 
    }
    
    .progress-header {
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        font-size: 13px; 
        font-weight: 600; 
        color: #4b5563; 
        margin-bottom: 8px;
    }

    .progress-percent-badge {
        background: #fef08a; 
        color: #000; 
        padding: 2px 6px; 
        border-radius: 4px; 
        font-size: 11px;
    }

    .custom-progress-bar {
        width: 100%; 
        height: 8px; 
        background-color: #fef08a; 
        border-radius: 10px; 
        overflow: hidden;
    }
    
    .custom-progress-fill {
        height: 100%; 
        background-color: #eab308; 
        border-radius: 10px; 
        transition: width 0.5s ease-in-out;
    }

    .premium-warning-msg {
        background: #fffbeb; 
        border: 1px solid #fde68a; 
        color: #d97706; 
        padding: 10px 15px; 
        border-radius: 6px; 
        font-size: 12px; 
        display: flex; 
        gap: 8px; 
        align-items: center; 
        position: relative; 
        z-index: 1;
    }

    .premium-login-box {
        background-color: #ffffff; 
        border: 1px solid #f3f4f6; 
        padding: 12px 15px; 
        border-radius: 8px; 
        display: flex; 
        align-items: center; 
        gap: 10px; 
        color: #4b5563; 
        font-size: 13px; 
        position: relative; 
        z-index: 1; 
        margin-bottom: 15px;
    }
    /* ==================== /PREMIUM BOX STYLES ==================== */
</style>

<div class="checkout_page">
    <div class="container-custom">
        
        {{-- Product Header Card --}}
        <div class="c-card">
            <div class="c-card-body product-header-wrap">
                <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                <div>
                    <h1>{{ $product->title }}</h1>
                    <p>{{ productType($product->type) }}</p>
                </div>
            </div>
        </div>

        {{-- ==================== PREMIUM BOX START (এখন এখানে প্রোডাক্ট ক্যাটাগরির নিচে) ==================== --}}
        @php
            $showPremiumBox = $product->is_premium ?? false;
        @endphp
        @if ($showPremiumBox)
        @php
            $target     = $product->premium_unlock_target ?? 0;
            $spent      = $userTotalSpent ?? 0;
            $remaining  = max(0, $target - $spent);
            $progress   = $target > 0 ? min(100, ($spent / $target) * 100) : 0;
            $isUnlocked = $premiumUnlocked ?? false;
        @endphp

        <div class="premium-lock-container">
            <div class="premium-badge">
                <i class="fas fa-crown"></i> বিশেষ অফার
            </div>
            
            <div class="premium-card-header">
                <i class="fas fa-lock"></i> এই প্রোডাক্টটি শুধু বিশেষ ইউজারদের জন্য আনলক হবে
            </div>
            
            <div class="premium-card-body">
                <div class="premium-main-text">
                    আপনার একাউন্ট থেকে মোট <span class="premium-amount-badge">৳{{ number_format($target) }}</span> বা তার বেশি টপআপ করলেই এই অফারটি আপনার জন্য স্থায়ীভাবে আনলক হয়ে যাবে।
                </div>

                @guest
                    <div class="premium-login-box">
                        <i class="fas fa-user-circle" style="color: #facc15; font-size: 16px;"></i>
                        <span>আপনার প্রগ্রেস দেখতে প্রথমে <a href="/login" style="color: #16a34a; font-weight: 700; text-decoration: none; border-bottom: 1px dashed #16a34a;">লগইন</a> করুন।</span>
                    </div>
                @endguest

                @auth
                <div class="premium-stats-grid">
                    <div class="premium-stat-box">
                        <div class="stat-label">আপনার মোট খরচ</div>
                        <div class="stat-value-spent">৳{{ number_format($spent) }}</div>
                    </div>
                    <div class="premium-stat-box">
                        <div class="stat-label">আনলক টার্গেট</div>
                        <div class="stat-value-target">৳{{ number_format($target) }}</div>
                    </div>
                </div>

                <div class="premium-progress-wrapper">
                    <div class="progress-header">
                        <span>অগ্রগতি</span>
                        <span class="progress-percent-badge">{{ number_format($progress, 0) }}%</span>
                    </div>
                    <div class="custom-progress-bar">
                        <div class="custom-progress-fill" style="width: {{ $progress }}%;"></div>
                    </div>
                </div>

                @if(!$isUnlocked && $remaining > 0)
                    <div class="premium-warning-msg">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>আরও <strong>{{ number_format($remaining) }} টাকার</strong> টপআপ করলেই ভিআইপি এক্সেস আনলক হবে!</span>
                    </div>
                @endif
                @endauth
            </div>
        </div>
        @endif
        {{-- ==================== PREMIUM BOX END ==================== --}}

        {{-- MAIN CHECKOUT FORM --}}
        <form method="POST" action="{{ route('user.topup.buynow') }}">
            @csrf
            <input type="hidden" name="variation_id" id="variation_id" value="">
            <input type="hidden" name="variation_price" id="variation_price" value="">
            @if ($settings->wallet)
                <input type="hidden" name="payment_method" id="payment_method" value="wallet">
            @else
                <input type="hidden" name="payment_method" id="payment_method" value="fentaspay">
            @endif

            <div class="checkout-grid">
                
                {{-- LEFT COLUMN: SELECT RECHARGE --}}
                <div class="checkout-left">
                    <div class="c-card">
                        <div class="c-card-body">
                            <div class="step-title">
                                <div class="step-title-left">
                                    <div class="step-circle">1</div>
                                    <h2>Select Recharge</h2>
                                </div>
                                {{-- COIN DISPLAY --}}
                                <div id="reward_coin_display" style="font-size: 15px; font-weight: 600; color: #1e293b;">
                                    Win <span id="coin_amount" style="color: #f97316;">0</span> Coins 
                                </div>
                            </div>
                            
                            <div class="variation_grid">
                                @forelse($product->variations as $variation)
                                    <button type="button" class="variation_list @if ($variation->stock < 1 || ($product->isVoucher() && count($variation->vouchers) < 1)) stockout @endif" id="{{ $variation->id }}" data-price="{{ $variation->price }}" data-coins="{{ $variation->reward_coins ?? 0 }}">
                                        
                                        @if ($variation->stock < 1 || ($product->isVoucher() && count($variation->vouchers) < 1))
                                            <span class="stock-out-badge">Stock Out</span>
                                        @endif

                                        <span class="var-title">{{ $variation->title }}</span>
                                        <span class="var-price">{{ price($variation->price) }}</span>
                                    </button>
                                @empty
                                    <div style="grid-column: span 3; text-align: center; color: #6c757d; padding: 20px 0;">
                                        {{ __('No recharge package found to show.') }}
                                    </div>
                                @endforelse
                            </div>

                            @if($product->has_tutorial)
                            <div style="margin-top: 15px;">
                                <a href="{{ $product->tutorial_link }}" target="_blank" style="color: #e67e22; font-size: 13px; text-decoration: none; font-weight: 600;">
                                    <i class="fas fa-external-link-square-alt"></i> {{ $product->tutorial_text }} <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: ACCOUNT INFO & PAYMENT --}}
                <div class="checkout-right">
                    
                    {{-- Step 2: Account Info --}}
                    @if ($product->isTopup() || $product->isInGame() || $product->isSubscription())
                    <div class="c-card">
                        <div class="c-card-body">
                            <div class="step-title">
                                <div class="step-title-left">
                                    <div class="step-circle">2</div>
                                    <h2>Account Info</h2>
                                </div>
                            </div>
                            
                            @if ($product->isTopup())
                                <div class="uid-container">
                                    <div class="uid-box">
                                        <label class="input-label">Player Id</label>
                                        <input type="number" name="account_info[player_id]" id="uid" class="uid-input" placeholder="Enter your UID" required>
                                        <div id="uidCheckBtn" class="uid-checkBtn">
                                            Click to check player name
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($product->isSubscription())
                                <div>
                                    <label class="input-label">{{ $product->input }}</label>
                                    <input name="account_info[subscription_details]" id="player_id" type="text" placeholder="{{ $product->input }}" class="form-input-dd" required>
                                </div>
                            @endif

                            @if ($product->isInGame())
                                <div style="display: flex; flex-direction: column; gap: 10px;">
                                    <div>
                                        <label class="input-label">{{ __('Account Type') }}</label>
                                        <select name="account_info[account_type]" id="game_account_type" class="form-input-dd">
                                            <option value="Gmail">Gmail</option>
                                            <option value="Facebook">Facebook</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="input-label">Enter Email/Number</label>
                                        <input name="account_info[game_account]" id="game_account" type="text" placeholder="Enter Email/Number" class="form-input-dd" required>
                                    </div>
                                    <div>
                                        <label class="input-label">Password</label>
                                        <input name="account_info[game_password]" id="game_password" type="text" placeholder="Enter Password" class="form-input-dd" required>
                                    </div>
                                    <div>
                                        <label class="input-label">Account Back Up If Have</label>
                                        <input name="account_info[game_backup]" id="game_backup" type="text" placeholder="Enter Back Up Code" class="form-input-dd">
                                    </div>
                                    @if (!empty($settings->backup_code_video_link))
                                        <div style="margin-top: 5px;">
                                            <a href="{{ $settings->backup_code_video_link }}" target="_blank" style="color: #28a745; font-size: 12px; text-decoration: none; font-weight: 600;">কিভাবে ফেসবুক একাউন্ট এর ব্যাকআপ কোড বের করবেন?</a>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- Quantity Selector (For Voucher) --}}
                    @if ($product->isVoucher())
                    <div class="c-card">
                        <div class="c-card-body" style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="input-label" style="margin: 0;">Quantity</span>
                            <div style="display: flex; align-items: center; border: 1px solid #dee2e6; border-radius: 4px; overflow: hidden;">
                                <button type="button" id="decrease" style="padding: 5px 12px; background: #f8f9fa; border: none; border-right: 1px solid #dee2e6; cursor: pointer;">-</button>
                                <input value="1" min="1" autocomplete="off" type="number" style="width: 50px; text-align: center; border: none; outline: none; font-size: 13px;" id="quantity" name="quantity">
                                <button type="button" id="increase" style="padding: 5px 12px; background: #f8f9fa; border: none; border-left: 1px solid #dee2e6; cursor: pointer;">+</button>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Step 3: Payment Option --}}
                    <div class="c-card">
                        <div class="c-card-body">
                            <div class="step-title">
                                <div class="step-title-left">
                                    <div class="step-circle">3</div>
                                    <h2>Payment Methods</h2>
                                </div>
                            </div>
                            
                            <div class="payment-grid">
                                @if ($settings->wallet)
                                <div class="pm_list" id="wallet">
                                    <input id="pay_wallet" name="send" type="radio" class="hidden" value="1" checked>
                                    <label for="pay_wallet">
                                        <div class="pm-check-icon"><i class="fas fa-check"></i></div>
                                        <img src="{{ asset('assets/template/images/wallet.png') }}" class="h-8 mx-auto mb-1" style="height: 35px; object-fit: contain;"> 
                                        <span style="font-size: 11px; color: #000; font-weight: 500; display: block;">
                                            {{ __('Wallet Pay') }}
                                            @auth
                                                ({{ $settings->currency_symbol }}<span id='wallet_balance'>{{ amount(auth()->user()->balance) }}</span>)
                                            @endauth
                                        </span> 
                                    </label>
                                </div>
                                @endif
                                
                                <div class="pm_list" id="payment_gateway">
                                    <input id="sslcom" name="send" type="radio" class="hidden" value="2" {{ !$settings->wallet ? 'checked' : '' }}>
                                    <label for="sslcom">
                                        <div class="pm-check-icon"><i class="fas fa-check"></i></div>
                                        <img src="{{ asset('assets/template/images/bd_payments.png') }}" class="h-8 mx-auto mb-1" style="height: 35px; object-fit: contain;"> 
                                        <span style="font-size: 11px; color: #000; font-weight: 500; display: block;">{{ __('Instant Pay') }}</span> 
                                    </label>
                                </div>
                            </div>

                            <div class="small-info-text">
                                <div class="balance-part" style="margin-bottom: 3px;">
                                    <i class="fas fa-info-circle"></i> আপনার অ্যাকাউন্ট ব্যালেন্স: 
                                    <b>
                                        {{ $settings->currency_symbol }}
                                        @auth {{ amount(auth()->user()->balance) }} @else 0 @endauth
                                    </b>
                                </div>
                                <div class="amount-part" style="margin-bottom: 5px;">
                                    <i class="fas fa-info-circle"></i> প্রোডাক্ট কিনতে প্রয়োজন: <b>৳<span id="total_cost">0</span></b>
                                </div>
                            </div>

                            <div style="margin-top: 10px;">
                                @auth
                                    <button class="btn-custom buy_now_btn" id="buy_now" type="submit" disabled> {{ __('BUY NOW') }} </button>
                                @else
                                    <a href="/login" style="text-decoration: none;">
                                        <button class="btn-custom" type="button"> {{ __('LOG IN') }} </button>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>

        {{-- Rules Card --}}
        <div class="c-card rules-card">
            <div class="c-card-body">
                <div class="rules-header"><i class="fas fa-file-contract" style="color: var(--theme-color);"></i> Rules & Conditions</div>
                <div class="rules-body">
                    {!! $product->content !!}
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('script')
@include('scripts.checkout')
<script>
    $(document).ready(function () {
        // UID Checker ফাংশন
        $('#uidCheckBtn').on('click', function () {
            var id = $('#uid').val().trim();
            var box = $('#uidCheckBtn');

            if (id) {
                var url = "{{ route('uidcheck') }}";
                box.html('Loading name...');

                $.post(url, {
                    id: id,
                    _token: "{{ csrf_token() }}"
                })
                .done(function (response) {
                    const nickname = response.nickname ?? 'No nickname found';
                    box.html(nickname);
                })
                .fail(function () {
                    box.html('Error occurred while checking Player ID.');
                });

            } else {
                box.html('Please enter a valid Player ID.');
            }
        });

        // ভিউ সিলেকশন হ্যান্ডলার (স্টক আউট আইটেমে ক্লিক বন্ধ রাখা হয়েছে)
        $('.variation_list').on('click', function() {
            if($(this).hasClass('stockout')) return;
            $('.variation_list').removeClass('active');
            $(this).addClass('active');
            
            // COIN UPDATE
            var coins = parseInt($(this).attr('data-coins')) || 0;
            var qty = parseInt($('#quantity').val()) || 1;
            $('#coin_amount').text(coins * qty);
        });

        // Quantity change handlers for coin update
        $('#increase, #decrease').on('click', function() {
            var qty = parseInt($('#quantity').val()) || 1;
            var activeVar = $('.variation_list.active');
            if(activeVar.length) {
                var coins = parseInt(activeVar.attr('data-coins')) || 0;
                $('#coin_amount').text(coins * qty);
            }
        });

        // Also update coin on quantity input change
        $('#quantity').on('change', function() {
            var qty = parseInt($(this).val()) || 1;
            var activeVar = $('.variation_list.active');
            if(activeVar.length) {
                var coins = parseInt(activeVar.attr('data-coins')) || 0;
                $('#coin_amount').text(coins * qty);
            }
        });
    });

    // ==================== PREMIUM LOCK JS ====================
    @if ($product->is_premium ?? false)
    $(function () {
        var isUnlocked = {{ ($premiumUnlocked ?? false) ? 'true' : 'false' }};

        if (!isUnlocked) {
            // ভ্যারিয়েশন বাটন লক করা
            $('.variation_list').each(function() {
                if ($(this).hasClass('stockout')) return;

                $(this).prop('disabled', true);
                $(this).addClass('locked-item');
                $(this).css({
                    'opacity': '0.4',
                    'cursor': 'not-allowed'
                });
                $(this).attr('title', 'এই প্যাকেজ কিনতে আনলক টার্গেট পূরণ করুন');

                $(this).off('click').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    alert('ভিআইপি এক্সেস আনলক করতে আরও {{ number_format($remaining) }} টাকা টপআপ করুন।');
                });
            });

            // বাই নাও (Buy Now) বাটন লক করা
            var $buyBtn = $('#buy_now');
            if ($buyBtn.length) {
                $buyBtn.prop('disabled', true);
                $buyBtn.css({
                    'opacity': '0.4',
                    'cursor': 'not-allowed'
                });
                $buyBtn.text('Offer Locked');
                $buyBtn.attr('title', 'আনলক টার্গেট পূরণ না হওয়া পর্যন্ত অর্ডার করা যাবে না');
            }

            // প্লেয়ার আইডি ইনপুট লক করা
            $('#player_id').prop('disabled', true);

            // প্রোডাক্ট কোয়ান্টিটি ইনক্রিমেন্ট ও ডিক্রিমেন্ট বাটন লক করা
            $('#increase, #decrease').css('pointer-events', 'none');
        }
    });
    @endif
    // ==================== /PREMIUM LOCK JS ====================
</script>
@endpush