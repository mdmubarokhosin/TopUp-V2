@extends('layouts.app')

@section('title')
{{ __('Claim Your Spin Reward') }} {{ __('-') }} {{ $settings->site_title }}
@endsection

@section('content')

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
        border: 1px solid var(--theme-color) !important;
        background: #fff;
    }

    .product-header-wrap img {
        width: 75px; 
        height: 75px;
        border-radius: 4px;
        border: 1px solid #dee2e6;
        object-fit: cover;
    }

    .product-header-wrap h1 {
        font-size: 18px;
        font-weight: 600;
        color: #212529;
        margin: 0 0 4px 0;
    }

    .product-header-wrap p {
        font-size: 13px;
        color: #6c757d;
        margin: 0;
    }

    .reward-badge {
        background: var(--theme-color); 
        color: #fff; 
        padding: 2px 10px; 
        border-radius: 4px; 
        font-size: 11px; 
        font-weight: bold;
        display: inline-block;
        margin-bottom: 5px;
    }

    /* Info Alert Box */
    .info-alert-box {
        background: #f5f3ff; 
        border: 1px solid #ddd6fe; 
        border-radius: 4px;
        padding: 12px 15px;
        margin-bottom: 20px;
    }

    .info-alert-box p {
        font-size: 13px;
        color: #5b21b6;
        margin: 0;
        font-weight: 500;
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

    /* Locked Package Card View */
    .locked-package-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 55px;
        background: #ede9fe;
        border: 1px solid #7653e2;
        border-radius: 4px;
        padding: 0 15px;
    }

    .locked-package-card span {
        font-size: 14px;
        font-weight: 600;
        color: #000;
    }

    .locked-package-card .price-part {
        font-weight: 700;
        color: var(--theme-color);
        font-size: 14px;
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
        padding: 10px;
        border-radius: 4px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-size: 14px;
        transition: 0.3s;
        text-transform: uppercase;
    }

    .btn-custom:hover { background: var(--theme-hover) !important; }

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
        margin-bottom: 12px;
    }
    
    .small-info-text i {
        margin-right: 4px;
        color: var(--theme-color);
    }

    .small-info-text b {
        color: var(--theme-color);
        font-size: 14px;
    }
</style>

<div class="checkout_page">
    <div class="container-custom">
        
        {{-- Product / Reward Header Card --}}
        <div class="c-card">
            <div class="c-card-body product-header-wrap">
                <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                <div>
                    <span class="reward-badge">🎉 {{ __('আপনার স্পিন পুরস্কার') }}</span>
                    <h1>{{ $product->title }} — {{ $variation->title }}</h1>
                    <p>{{ productType($product->type) }}</p>
                </div>
            </div>
        </div>

        {{-- Top Notification Info Box --}}
        <div class="info-alert-box">
            <p>
                🎁 {{ __('এই প্যাকেজটি আপনার স্পিন থেকে অটো-সিলেক্ট হয়ে লক করা আছে। শুধু নিচের তথ্য দিয়ে অর্ডারটি সম্পন্ন করুন।') }}
            </p>
        </div>

        {{-- MAIN CHECKOUT FORM --}}
        <form method="POST" action="{{ route('user.spin.checkout.confirm') }}">
            @csrf
            <input type="hidden" name="variation_id" value="{{ $variation->id }}">
            <input type="hidden" name="quantity" value="1">
            @if ($settings->wallet)
                <input type="hidden" name="payment_method" id="payment_method" value="wallet">
            @else
                <input type="hidden" name="payment_method" id="payment_method" value="fentaspay">
            @endif

            <div class="checkout-grid">
                
                {{-- LEFT COLUMN: LOCKED RECHARGE --}}
                <div class="checkout-left">
                    <div class="c-card">
                        <div class="c-card-body">
                            <div class="step-title">
                                <div class="step-title-left">
                                    <div class="step-circle">1</div>
                                    <h2>Locked Package (Auto Selected)</h2>
                                </div>
                            </div>
                            
                            <div class="locked-package-card">
                                <div>
                                    <i class="fas fa-lock" style="color:#7653e2; margin-right:8px;"></i>
                                    <span>{{ $variation->title }}</span>
                                </div>
                                <div class="price-part">{{ price($variation->price) }}</div>
                            </div>

                            <p style="font-size: 12px; color: #6c757d; margin-top: 10px; margin-bottom: 0;">
                                {{ __('স্পিনে জেতার কারণে এই প্যাকেজটি অটো-লক করা হয়েছে, তাই অন্য প্যাকেজ সিলেক্ট করার প্রয়োজন নেই।') }}
                            </p>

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
                                </div>
                            @endif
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
                                    <input id="wallet_radio" name="send" type="radio" class="hidden" value="1" checked>
                                    <label for="wallet_radio">
                                        <div class="pm-check-icon"><i class="fas fa-check"></i></div>
                                        <img src="{{ asset('assets/template/images/wallet.png') }}" style="height: 35px; object-fit: contain; margin: 0 auto 5px auto; display: block;"> 
                                        <span style="font-size: 11px; color: #000; font-weight: 500; display: block;">
                                            {{ __('Wallet Pay') }}
                                            ({{ $settings->currency_symbol }}{{ amount(auth()->user()->balance) }})
                                        </span> 
                                    </label>
                                </div>
                                @endif
                                
                                <div class="pm_list" id="payment_gateway">
                                    <input id="sslcom_radio" name="send" type="radio" class="hidden" value="2" {{ !$settings->wallet ? 'checked' : '' }}>
                                    <label for="sslcom_radio">
                                        <div class="pm-check-icon"><i class="fas fa-check"></i></div>
                                        <img src="{{ asset('assets/template/images/bd_payments.png') }}" style="height: 35px; object-fit: contain; margin: 0 auto 5px auto; display: block;"> 
                                        <span style="font-size: 11px; color: #000; font-weight: 500; display: block;">{{ __('Instant Pay') }}</span> 
                                    </label>
                                </div>
                            </div>

                            <div class="small-info-text">
                                <i class="fas fa-info-circle"></i> {{ __('অর্ডারটি সম্পন্ন করতে আপনার প্রয়োজন:') }}
                                <b>{{ price($variation->price) }}</b>
                            </div>

                            <div style="margin-top: 10px;">
                                <button class="btn-custom" id="claim_buy_now" type="submit">
                                    {{ __('CLAIM & ORDER NOW') }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>

    </div>
</div>

@endsection

@push('script')
<script>
$(document).ready(function () {
    // পেমেন্ট মেথড রেডিও বাটনের ভ্যালুর সাথে হিডেন ফিল্ড সিঙ্ক
    $('input[name="send"]').on('change', function () {
        var val = $(this).val();
        $('#payment_method').val(val == '1' ? 'wallet' : 'fentaspay');
    });

    // UID নাম চেকার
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
});
</script>
@endpush
