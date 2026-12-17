@extends('layouts.app')

@section('title')
    {{ __('My Orders') }} - {{ $settings->site_title ?? 'Topup' }}
@endsection

@section('content')

<style>
    :root {
        --order-primary: {{ $settings->theme_color ?? '#2563eb' }};
        --order-dark: color-mix(in srgb, var(--order-primary) 78%, #000);
        --order-bg: #f6f8fc;
        --order-text: #111827;
        --order-muted: #64748b;
        --order-border: #e7ebf2;
    }

    .orders-page {
        max-width: 1050px;
        margin: 0 auto;
        padding: 22px 14px 70px;
        color: var(--order-text);
    }

    .orders-page * {
        box-sizing: border-box;
    }

    /* HERO */
    .orders-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 28px;
        color: #fff;
        background:
            radial-gradient(circle at 90% 10%, rgba(255,255,255,.22), transparent 28%),
            radial-gradient(circle at 10% 90%, rgba(255,255,255,.12), transparent 30%),
            linear-gradient(135deg, var(--order-dark), var(--order-primary));
        box-shadow: 0 18px 45px color-mix(
            in srgb,
            var(--order-primary) 22%,
            transparent
        );
    }

    .orders-hero::before,
    .orders-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .orders-hero::before {
        width: 190px;
        height: 190px;
        right: -75px;
        top: -90px;
        border: 28px solid rgba(255,255,255,.08);
    }

    .orders-hero::after {
        width: 130px;
        height: 130px;
        left: -70px;
        bottom: -75px;
        border: 20px solid rgba(255,255,255,.07);
    }

    .orders-hero-content {
        position: relative;
        z-index: 2;
    }

    .orders-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .orders-title {
        margin: 16px 0 7px;
        font-size: clamp(28px, 5vw, 42px);
        line-height: 1.05;
        font-weight: 950;
        letter-spacing: -.8px;
    }

    .orders-subtitle {
        max-width: 620px;
        color: rgba(255,255,255,.82);
        font-size: 14px;
        line-height: 1.65;
    }

    .orders-stat-row {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
    }

    .orders-stat {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 11px;
        background: rgba(255,255,255,.11);
        border: 1px solid rgba(255,255,255,.13);
        font-size: 11px;
        font-weight: 800;
    }

    /* SECTION HEADER */
    .orders-section-head {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 12px;
        margin: 25px 0 13px;
    }

    .orders-kicker {
        color: var(--order-primary);
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .orders-heading {
        margin-top: 3px;
        font-size: 25px;
        font-weight: 950;
    }

    .orders-count {
        padding: 7px 11px;
        border-radius: 30px;
        color: var(--order-primary);
        background: color-mix(
            in srgb,
            var(--order-primary) 9%,
            #fff
        );
        font-size: 11px;
        font-weight: 850;
        white-space: nowrap;
    }

    /* ORDER CARD */
    .orders-list {
        display: grid;
        gap: 13px;
    }

    .order-card {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--order-border);
        border-radius: 22px;
        box-shadow: 0 9px 30px rgba(15,23,42,.045);
        transition: .22s ease;
    }

    .order-card:hover {
        transform: translateY(-2px);
        border-color: color-mix(
            in srgb,
            var(--order-primary) 25%,
            #e7ebf2
        );
        box-shadow: 0 14px 35px rgba(15,23,42,.07);
    }

    .order-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 19px;
        border-bottom: 1px solid #f0f2f5;
    }

    .order-info {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .order-icon {
        width: 45px;
        height: 45px;
        flex: 0 0 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        color: var(--order-primary);
        background: color-mix(
            in srgb,
            var(--order-primary) 10%,
            #fff
        );
    }

    .order-icon svg {
        width: 23px;
        height: 23px;
    }

    .order-id {
        font-size: 14px;
        font-weight: 900;
    }

    .order-date {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 10px;
    }

    .order-price {
        text-align: right;
        font-size: 18px;
        font-weight: 950;
        white-space: nowrap;
    }

    .order-body {
        padding: 17px 19px;
    }

    /* PACKAGE */
    .package-box {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 13px;
        padding: 12px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #edf0f5;
    }

    .package-icon {
        width: 35px;
        height: 35px;
        flex: 0 0 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: var(--order-primary);
        background: color-mix(
            in srgb,
            var(--order-primary) 10%,
            #fff
        );
    }

    .package-label {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .package-value {
        margin-top: 3px;
        font-size: 12px;
        font-weight: 850;
    }

    /* ACCOUNT INFO */
    .account-section {
        margin-top: 12px;
        padding: 14px;
        border-radius: 16px;
        background: #fbfcfe;
        border: 1px solid #edf0f5;
    }

    .account-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 11px;
        font-size: 12px;
        font-weight: 900;
    }

    .account-title-icon {
        width: 29px;
        height: 29px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        color: var(--order-primary);
        background: color-mix(
            in srgb,
            var(--order-primary) 10%,
            #fff
        );
    }

    .account-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .account-field {
        min-width: 0;
        padding: 10px;
        border: 1px solid #edf0f5;
        border-radius: 11px;
        background: #fff;
    }

    .account-field-label {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .account-field-value {
        margin-top: 4px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
        word-break: break-word;
    }

    /* FOOTER */
    .order-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 15px;
        padding-top: 14px;
        border-top: 1px solid #f0f2f5;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 30px;
        background: #f1f5f9;
        font-size: 10px;
        font-weight: 900;
        text-transform: capitalize;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .pay-now {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 36px;
        padding: 8px 14px;
        border-radius: 11px;
        text-decoration: none !important;
        color: #fff !important;
        background: linear-gradient(
            135deg,
            var(--order-primary),
            var(--order-dark)
        );
        box-shadow: 0 7px 18px color-mix(
            in srgb,
            var(--order-primary) 20%,
            transparent
        );
        font-size: 10px;
        font-weight: 900;
        transition: .2s ease;
    }

    .pay-now:hover {
        transform: translateY(-1px);
        opacity: .92;
    }

    /* EMPTY */
    .empty-orders {
        padding: 55px 20px;
        text-align: center;
        background: #fff;
        border: 1px dashed #dce2ea;
        border-radius: 22px;
    }

    .empty-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        color: var(--order-primary);
        background: color-mix(
            in srgb,
            var(--order-primary) 9%,
            #fff
        );
    }

    .empty-icon svg {
        width: 29px;
        height: 29px;
    }

    .empty-orders strong {
        display: block;
        font-size: 15px;
        font-weight: 900;
    }

    .empty-orders span {
        display: block;
        margin-top: 5px;
        color: #94a3b8;
        font-size: 11px;
    }

    .order-now {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 17px;
        padding: 10px 17px;
        border-radius: 11px;
        text-decoration: none !important;
        color: #fff !important;
        background: var(--order-primary);
        font-size: 11px;
        font-weight: 900;
        transition: .2s ease;
    }

    .order-now:hover {
        transform: translateY(-1px);
    }

    /* PAGINATION */
    .pagination-wrap {
        margin-top: 15px;
        padding: 13px;
        overflow-x: auto;
        text-align: center;
        background: #fff;
        border: 1px solid var(--order-border);
        border-radius: 15px;
    }

    /* MODAL */
    .orders-modal .modal-content {
        overflow: hidden;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 25px 70px rgba(15,23,42,.18);
    }

    .orders-modal .modal-header {
        padding: 17px 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .orders-modal .modal-title {
        font-weight: 900;
    }

    .orders-modal .modal-body {
        padding: 0;
    }

    .orders-modal-body {
        padding: 20px;
        color: #334155;
        font-size: 13px;
        line-height: 1.7;
        word-break: break-word;
    }

    .orders-modal .modal-footer {
        border-top: 1px solid #edf0f5;
    }

    /* MOBILE */
    @media(max-width: 760px) {
        .orders-page {
            padding: 13px 10px 55px;
        }

        .orders-hero {
            padding: 23px 18px;
            border-radius: 22px;
        }

        .orders-title {
            font-size: 30px;
        }

        .order-card-top {
            align-items: flex-start;
        }

        .account-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 480px) {
        .orders-stat {
            flex: 1;
            justify-content: center;
        }

        .order-card-top,
        .order-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .order-price {
            text-align: left;
            padding-left: 56px;
            margin-top: -5px;
        }

        .pay-now {
            width: 100%;
        }

        .orders-section-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .orders-count {
            align-self: flex-start;
        }
    }
</style>


<div class="orders-page">

    {{-- HERO --}}
    <section class="orders-hero">

        <div class="orders-hero-content">

            <div class="orders-eyebrow">
                <span>✦</span>
                {{ __('Order Center') }}
            </div>

            <h1 class="orders-title">
                {{ __('My Orders') }}
            </h1>

            <div class="orders-subtitle">
                {{ __('Track your orders, packages, account information and payment status from one place.') }}
            </div>

            <div class="orders-stat-row">

                <div class="orders-stat">
                    <span>✓</span>
                    {{ __('Order Tracking') }}
                </div>

                <div class="orders-stat">
                    <span>⚡</span>
                    {{ __('Fast Access') }}
                </div>

                <div class="orders-stat">
                    <span>◈</span>
                    {{ __('Secure Details') }}
                </div>

            </div>

        </div>

    </section>


    {{-- SECTION HEADER --}}
    <div class="orders-section-head">

        <div>
            <div class="orders-kicker">
                {{ __('Account Activity') }}
            </div>

            <div class="orders-heading">
                {{ __('Your Orders') }}
            </div>
        </div>

        <div class="orders-count">
            {{ $orders->total() }} {{ __('Orders') }}
        </div>

    </div>


    {{-- ORDERS --}}
    @forelse ($orders as $order)

        <div class="orders-list">

            <article class="order-card">

                {{-- TOP --}}
                <div class="order-card-top">

                    <div class="order-info">

                        <div class="order-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 3H5c-1.1 0-2 .9-2 2v14
                                c0 1.1.9 2 2 2h14c1.1 0 2-.9
                                2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z
                                M7 7h10v2H7V7zm0 4h7v2H7v-2zm0 4h5v2H7v-2z"/>
                            </svg>
                        </div>

                        <div>
                            <div class="order-id">
                                {{ __('Order') }} #{{ $order->id }}
                            </div>

                            <div class="order-date">
                                {{ custom_date($order) }}
                            </div>
                        </div>

                    </div>

                    <div class="order-price">
                        {{ price($order->amount) }}
                    </div>

                </div>


                {{-- BODY --}}
                <div class="order-body">

                    {{-- PACKAGE --}}
                    <div class="package-box">

                        <div class="package-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2
                                c0 1.66 1.34 3 3 3s3-1.34 3-3h6
                                c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4z
                                M6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5
                                1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z
                                M17 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5
                                1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z
                                M17 12V9.5h2.5l1.96 2.5H17z"/>
                            </svg>
                        </div>

                        <div>

                            <div class="package-label">
                                {{ __('Package') }}
                            </div>

                            <div class="package-value">
                                @if (!empty($order->variation->title))
                                    {{ $order->variation->title }}
                                @else
                                    {{ __('N/A') }}
                                @endif
                            </div>

                        </div>

                    </div>


                    {{-- ACCOUNT INFORMATION --}}
                    @if (!empty($order->account_info))

                        @php
                            $accountInfo = json_decode(
                                json_encode($order->account_info),
                                true
                            );
                        @endphp

                        @if(
                            isset($accountInfo['account_type']) ||
                            isset($accountInfo['player_id']) ||
                            isset($accountInfo['subscription_details'])
                        )

                            <div class="account-section">

                                <div class="account-title">

                                    <div class="account-title-icon">
                                        <svg viewBox="0 0 24 24" fill="currentColor" width="17">
                                            <path d="M12 12c2.21 0 4-1.79
                                            4-4s-1.79-4-4-4-4 1.79-4
                                            4 1.79 4 4 4zm0 2c-2.67
                                            0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                        </svg>
                                    </div>

                                    {{ __('Account Information') }}

                                </div>


                                <div class="account-grid">

                                    @if(isset($accountInfo['account_type']))
                                        <div class="account-field">
                                            <div class="account-field-label">
                                                {{ __('Account Type') }}
                                            </div>
                                            <div class="account-field-value">
                                                {{ $accountInfo['account_type'] }}
                                            </div>
                                        </div>
                                    @endif


                                    @if(isset($accountInfo['game_account']))
                                        <div class="account-field">
                                            <div class="account-field-label">
                                                {{ __('Game Account') }}
                                            </div>
                                            <div class="account-field-value">
                                                {{ $accountInfo['game_account'] }}
                                            </div>
                                        </div>
                                    @endif


                                    @if(isset($accountInfo['game_password']))
                                        <div class="account-field">
                                            <div class="account-field-label">
                                                {{ __('Game Password') }}
                                            </div>
                                            <div class="account-field-value">
                                                {{ $accountInfo['game_password'] }}
                                            </div>
                                        </div>
                                    @endif


                                    @if(isset($accountInfo['game_backup']))
                                        <div class="account-field">
                                            <div class="account-field-label">
                                                {{ __('Game Backup') }}
                                            </div>
                                            <div class="account-field-value">
                                                {{ $accountInfo['game_backup'] }}
                                            </div>
                                        </div>
                                    @endif


                                    @if(isset($accountInfo['player_id']))
                                        <div class="account-field">
                                            <div class="account-field-label">
                                                {{ __('Player ID') }}
                                            </div>
                                            <div class="account-field-value">
                                                {{ $accountInfo['player_id'] }}
                                            </div>
                                        </div>
                                    @endif


                                    @if(isset($accountInfo['subscription_details']))
                                        <div class="account-field">
                                            <div class="account-field-label">
                                                {{ __('Subscription Details') }}
                                            </div>
                                            <div class="account-field-value">
                                                {{ $accountInfo['subscription_details'] }}
                                            </div>
                                        </div>
                                    @endif

                                </div>

                            </div>

                        @endif

                    @endif


                    {{-- ORDER FOOTER --}}
                    <div class="order-footer">

                        <span class="status-badge {{ \App\Constants\OrderStatus::color($order->status) }}">

                            <span class="status-dot"></span>

                            <span class="order-status">
                                {{ strtolower($order->status) }}
                            </span>

                        </span>


                        @if ($order->isPending())

                            <a
                                href="{{ route('user.order.pay', ['id' => $order->id]) }}"
                                class="pay-now"
                            >
                                {{ __('Pay Now') }}
                                <span>→</span>
                            </a>

                        @endif

                    </div>

                </div>

            </article>

        </div>

    @empty

        <div class="empty-orders">

            <div class="empty-icon">

                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14
                    c0 1.1.9 2 2 2h14c1.1 0 2-.9
                    2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z
                    M7 7h10v2H7V7zm0 4h7v2H7v-2z"/>
                </svg>

            </div>

            <strong>
                {{ __('No orders found') }}
            </strong>

            <span>
                {{ __('Your order history will appear here after your first order.') }}
            </span>

            <a
                href="../?#topup"
                class="order-now"
            >
                {{ __('Order Now') }}
                <span>→</span>
            </a>

        </div>

    @endforelse


    {{-- PAGINATION --}}
    @if ($orders->lastPage() > 1)

        <div class="pagination-wrap">
            {{ $orders->links('pagination') }}
        </div>

    @endif

</div>


{{-- DELIVERY MESSAGE MODAL --}}
<div
    id="delivery_message"
    class="modal orders-modal"
    tabindex="-1"
    role="dialog"
>
    <div
        class="modal-dialog modal-dialog-centered"
        role="document"
    >

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    {{ __('Delivery Message') }}
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            <div class="modal-body">

                <div
                    class="orders-modal-body"
                    id="show_message"
                ></div>

            </div>

            <div class="modal-footer">

                <a
                    href="{{ route('page', ['slug' => 'contact-us']) }}"
                    class="btn theme-btn"
                >
                    {{ __('Contact Us') }}
                </a>

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    {{ __('Close') }}
                </button>

            </div>

        </div>

    </div>
</div>


{{-- ORDER NOTE MODAL --}}
<div
    id="order_note"
    class="modal orders-modal"
    tabindex="-1"
    role="dialog"
>
    <div
        class="modal-dialog modal-dialog-centered"
        role="document"
    >

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    {{ __('Order Note') }}
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            <div class="modal-body">

                <div
                    class="orders-modal-body"
                    id="show_note"
                ></div>

            </div>

            <div class="modal-footer">

                <a
                    href="{{ route('page', ['slug' => 'contact-us']) }}"
                    class="btn theme-btn"
                >
                    {{ __('Contact Us') }}
                </a>

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    {{ __('Close') }}
                </button>

            </div>

        </div>

    </div>
</div>

@endsection


@push('script')
    @include('scripts.user.common')
@endpush