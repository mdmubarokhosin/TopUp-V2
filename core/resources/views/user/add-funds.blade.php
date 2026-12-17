@extends('layouts.app')

@section('title')
    {{ __('Add Fund') }} - {{ $settings->site_title ?? 'Topup' }}
@endsection

@section('content')

<style>
    /* Digital/Modern Font Import */
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap');

    :root {
        --fund-primary: {{ $settings->theme_color ?? '#2563eb' }};
        --fund-primary-dark: color-mix(in srgb, var(--fund-primary) 78%, #000);
        --fund-bg: #f6f8fc;
        --fund-text: #111827;
        --fund-muted: #64748b;
        --fund-border: #e7ebf2;
    }

    .fund-page {
        max-width: 850px; /* Adjusted for single column */
        margin: 0 auto;
        padding: 22px 14px 70px;
        color: var(--fund-text);
        font-family: 'Space Grotesk', sans-serif; /* Applied Digital Font */
    }

    .fund-page * {
        box-sizing: border-box;
    }

    /* HERO */
    .fund-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 28px;
        color: #fff;
        background:
            radial-gradient(circle at 90% 10%, rgba(255,255,255,.22), transparent 28%),
            radial-gradient(circle at 10% 90%, rgba(255,255,255,.12), transparent 30%),
            linear-gradient(135deg, var(--fund-primary-dark), var(--fund-primary));
        box-shadow: 0 18px 45px color-mix(in srgb, var(--fund-primary) 22%, transparent);
    }

    .fund-hero::before,
    .fund-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .fund-hero::before {
        width: 180px;
        height: 180px;
        right: -70px;
        top: -85px;
        border: 28px solid rgba(255,255,255,.08);
    }

    .fund-hero::after {
        width: 120px;
        height: 120px;
        left: -65px;
        bottom: -70px;
        border: 20px solid rgba(255,255,255,.07);
    }

    .fund-hero-content {
        position: relative;
        z-index: 2;
    }

    .fund-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .fund-title {
        margin: 16px 0 7px;
        font-size: clamp(28px, 5vw, 42px);
        line-height: 1.05;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .fund-subtitle {
        max-width: 600px;
        color: rgba(255,255,255,.85);
        font-size: 15px;
        line-height: 1.65;
    }

    .fund-secure-row {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
    }

    .fund-secure {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 10px;
        background: rgba(255,255,255,.11);
        border: 1px solid rgba(255,255,255,.13);
        font-size: 12px;
        font-weight: 600;
    }

    /* MAIN CONTENT */
    .fund-grid {
        max-width: 600px; /* Centered form without sidebar */
        margin: 25px auto 0;
    }

    .fund-card {
        background: #fff;
        border: 1px solid var(--fund-border);
        border-radius: 24px;
        box-shadow: 0 10px 35px rgba(15,23,42,.055);
    }

    .fund-card-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 21px;
        border-bottom: 1px solid #eef1f5;
    }

    .fund-head-icon {
        width: 45px;
        height: 45px;
        flex: 0 0 45px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--fund-primary);
        background: color-mix(in srgb, var(--fund-primary) 10%, #fff);
    }

    .fund-head-icon svg {
        width: 23px;
        height: 23px;
    }

    .fund-head-title {
        font-size: 18px;
        font-weight: 700;
    }

    .fund-head-text {
        margin-top: 2px;
        color: var(--fund-muted);
        font-size: 12px;
    }

    /* FORM */
    .fund-form {
        padding: 22px;
    }

    .amount-label {
        display: block;
        margin-bottom: 9px;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
    }

    .amount-wrap {
        position: relative;
    }

    .currency-symbol {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--fund-primary);
        font-size: 22px;
        font-weight: 700;
        z-index: 2;
    }

    .amount-input {
        width: 100%;
        height: 64px;
        padding: 0 17px 0 45px;
        border: 2px solid #e6eaf0;
        border-radius: 17px;
        outline: none;
        background: #fbfcfe;
        color: #111827;
        font-family: 'Space Grotesk', sans-serif; /* Digital Font inside input */
        font-size: 24px;
        font-weight: 700;
        transition: .2s ease;
    }

    .amount-input:focus {
        border-color: var(--fund-primary);
        background: #fff;
        box-shadow: 0 0 0 5px color-mix(in srgb, var(--fund-primary) 10%, transparent);
    }

    .amount-input::placeholder {
        color: #a0a8b5;
        font-size: 16px;
        font-weight: 500;
    }

    .amount-hint {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 9px;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 500;
    }

    .fund-submit {
        position: relative;
        overflow: hidden;
        width: 100%;
        min-height: 56px;
        margin-top: 17px;
        border: 0;
        border-radius: 16px;
        cursor: pointer;
        color: #fff;
        font-family: 'Space Grotesk', sans-serif;
        background: linear-gradient(
            135deg,
            var(--fund-primary),
            var(--fund-primary-dark)
        );
        box-shadow: 0 10px 25px color-mix(in srgb, var(--fund-primary) 25%, transparent);
        font-size: 15px;
        font-weight: 700;
        transition: .22s ease;
    }

    .fund-submit::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 60%;
        height: 100%;
        transform: skewX(-20deg);
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.25),
            transparent
        );
        transition: .55s;
    }

    .fund-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px color-mix(in srgb, var(--fund-primary) 30%, transparent);
    }

    .fund-submit:hover::before {
        left: 140%;
    }

    .fund-submit-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
    }

    .fund-submit svg {
        width: 20px;
        height: 20px;
    }

    /* VIDEO */
    .video-card {
        max-width: 600px;
        margin: 18px auto 0;
        overflow: hidden;
    }

    .video-wrap {
        padding: 18px;
    }

    .video-frame {
        width: 100%;
        min-height: 310px;
        display: block;
        border: 0;
        border-radius: 17px;
        background: #0f172a;
    }

    /* DEPOSITS */
    .history {
        margin-top: 35px;
    }

    .history-title {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 15px;
    }

    .history-kicker {
        color: var(--fund-primary);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .history-heading {
        margin-top: 3px;
        font-size: 25px;
        font-weight: 700;
    }

    .history-count {
        padding: 7px 12px;
        border-radius: 30px;
        color: var(--fund-primary);
        background: color-mix(in srgb, var(--fund-primary) 9%, #fff);
        font-size: 12px;
        font-weight: 600;
    }

    .deposit-list {
        display: grid;
        gap: 11px;
    }

    .deposit-item {
        position: relative;
        overflow: hidden;
        padding: 17px 20px;
        background: #fff;
        border: 1px solid var(--fund-border);
        border-radius: 19px;
        box-shadow: 0 7px 24px rgba(15,23,42,.045);
        transition: .2s ease;
    }

    .deposit-item:hover {
        transform: translateY(-2px);
        border-color: color-mix(in srgb, var(--fund-primary) 25%, #e7ebf2);
    }

    .deposit-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .deposit-id {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .deposit-icon {
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        color: var(--fund-primary);
        background: color-mix(in srgb, var(--fund-primary) 9%, #fff);
    }

    .deposit-id strong {
        display: block;
        font-size: 15px;
        font-weight: 700;
    }

    .deposit-date {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 12px;
    }

    .deposit-amount {
        text-align: right;
        font-size: 20px;
        font-weight: 700;
        white-space: nowrap;
    }

    .deposit-details {
        display: grid;
        grid-template-columns: repeat(3,1fr);
        gap: 8px;
        margin-top: 14px;
        padding-top: 13px;
        border-top: 1px solid #f0f2f5;
    }

    .deposit-detail {
        min-width: 0;
    }

    .deposit-detail-label {
        color: #94a3b8;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .deposit-detail-value {
        margin-top: 4px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .deposit-status-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 13px;
    }

    .deposit-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 30px;
        background: #f1f5f9;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .deposit-status-badge .deposit-status {
        font-size: inherit;
    }

    .pay-now {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        text-decoration: none !important;
        color: #fff !important;
        background: var(--fund-primary);
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .pay-now:hover {
        transform: translateY(-1px);
        opacity: .9;
    }

    .empty-deposit {
        padding: 45px 20px;
        text-align: center;
        background: #fff;
        border: 1px dashed #dce2ea;
        border-radius: 20px;
    }

    .empty-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        color: var(--fund-primary);
        background: color-mix(in srgb, var(--fund-primary) 9%, #fff);
        font-size: 24px;
        font-weight: 700;
    }

    .empty-deposit strong {
        display: block;
        font-size: 16px;
        font-weight: 700;
    }

    .empty-deposit span {
        display: block;
        margin-top: 4px;
        color: #94a3b8;
        font-size: 13px;
    }

    /* PAGINATION */
    .pagination-wrap {
        margin-top: 15px;
        padding: 13px;
        overflow-x: auto;
        text-align: center;
        background: #fff;
        border: 1px solid var(--fund-border);
        border-radius: 15px;
    }

    /* MOBILE */
    @media(max-width: 760px) {
        .fund-page {
            padding: 13px 10px 55px;
        }

        .fund-hero {
            padding: 23px 18px;
            border-radius: 22px;
        }

        .fund-title {
            font-size: 30px;
        }

        .video-frame {
            min-height: 240px;
        }

        .deposit-details {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width: 480px) {
        .fund-secure {
            flex: 1;
            justify-content: center;
        }

        .fund-card-head,
        .fund-form {
            padding: 16px;
        }

        .deposit-top {
            align-items: flex-start;
        }

        .deposit-amount {
            font-size: 16px;
        }

        .deposit-details {
            grid-template-columns: 1fr;
        }

        .deposit-status-wrap {
            align-items: stretch;
            flex-direction: column;
        }

        .pay-now {
            justify-content: center;
        }
    }
</style>


<div class="fund-page">

    {{-- ================= HERO ================= --}}
    <section class="fund-hero">
        <div class="fund-hero-content">

            <div class="fund-eyebrow">
                <span>✦</span>
                {{ __('Secure Wallet') }}
            </div>

            <h1 class="fund-title">
                {{ __('Add Funds') }}
            </h1>

            <div class="fund-subtitle">
                {{ __('Add money to your wallet securely and continue using all available services without interruption.') }}
            </div>

            <div class="fund-secure-row">
                <div class="fund-secure">✓ Secure Payment</div>
                <div class="fund-secure">⚡ Fast Processing</div>
                <div class="fund-secure">🛡️ Protected Wallet</div>
            </div>

        </div>
    </section>


    {{-- ================= ADD MONEY ================= --}}
    <div class="fund-grid">

        <div class="fund-card">

            <div class="fund-card-head">

                <div class="fund-head-icon">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 5H5v14h14V5zm-2 9h-3v3h-2v-3H9v-2h3V9h2v3h3v2z"/>
                    </svg>
                </div>

                <div>
                    <div class="fund-head-title">
                        {{ __('Add Money') }}
                    </div>

                    <div class="fund-head-text">
                        {{ __('Choose an amount to continue') }}
                    </div>
                </div>

            </div>

            <form
                method="POST"
                action="{{ route('user.deposit.addfund') }}"
                class="fund-form"
            >
                @csrf

                <label
                    for="amount"
                    class="amount-label"
                >
                    {{ __('Enter Amount') }}
                </label>

                <div class="amount-wrap">
                    <span class="currency-symbol">৳</span>

                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        min="1"
                        step="any"
                        inputmode="decimal"
                        autocomplete="off"
                        placeholder="{{ __('Enter amount') }}"
                        class="amount-input"
                        required
                    >
                </div>

                <div class="amount-hint">
                    <span>{{ __('Wallet top-up') }}</span>
                    <span>{{ __('BDT / TK') }}</span>
                </div>

                @if($errors->has('amount'))
                    <div style="margin-top:8px;color:#dc2626;font-size:12px;font-weight:700;">
                        {{ $errors->first('amount') }}
                    </div>
                @endif

                <button
                    type="submit"
                    class="fund-submit"
                >
                    <span class="fund-submit-inner">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10
                            10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm2.07-7.25
                            l-.9.92C13.45 11.32 13 12 13 13h-2v-.5c0-.8.45-1.55
                            1.17-2.27l1.24-1.26c.37-.36.59-.86.59-1.38
                            0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4
                            4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.16z"/>
                        </svg>
                        {{ __('Continue to Add Money') }}
                    </span>
                </button>

            </form>

        </div>
    </div>


    {{-- ================= HELP VIDEO ================= --}}
    @if(!empty($settings->add_money_video_link))

        <div class="fund-card video-card">

            <div class="fund-card-head">

                <div class="fund-head-icon">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M10 8.64 15.27 12 10 15.36V8.64M21 6.5
                        v11c0 1.1-.9 2-2 2H5c-1.1 0-2-.9-2-2v-11
                        c0-1.1.9-2 2-2h14c1.1 0 2 .9 2 2z"/>
                    </svg>
                </div>

                <div>
                    <div class="fund-head-title">
                        {{ __('How to Add Money') }}
                    </div>
                    <div class="fund-head-text">
                        {{ __('Watch the quick guide before making a deposit') }}
                    </div>
                </div>

            </div>

            <div class="video-wrap">
                <iframe
                    src="{{ $settings->add_money_video_link }}"
                    class="video-frame"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                ></iframe>
            </div>

        </div>

    @endif


    {{-- ================= DEPOSIT HISTORY ================= --}}
    <section class="history">

        <div class="history-title">
            <div>
                <div class="history-kicker">
                    {{ __('Wallet Activity') }}
                </div>
                <div class="history-heading">
                    {{ __('My Deposits') }}
                </div>
            </div>

            <div class="history-count">
                {{ $deposits->total() }} {{ __('Records') }}
            </div>
        </div>

        <div class="deposit-list">
            
            @forelse($deposits as $deposit)

                <div class="deposit-item">

                    <div class="deposit-top">

                        <div class="deposit-id">
                            <div class="deposit-icon">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20 4H4c-1.1 0-2 .9-2 2v12
                                    c0 1.1.9 2 2 2h16c1.1 0 2-.9
                                    2-2V6c0-1.1-.9-2-2-2zm0
                                    14H4V8h16v10zm-7-2h5v-2h-5v2z"/>
                                </svg>
                            </div>

                            <div>
                                <strong>
                                    {{ __('Deposit') }} #{{ $deposit->id }}
                                </strong>
                                <div class="deposit-date">
                                    {{ custom_date($deposit) }}
                                </div>
                            </div>
                        </div>

                        <div class="deposit-amount">
                            {{ price($deposit->amount) }}
                        </div>

                    </div>

                    <div class="deposit-details">

                        <div class="deposit-detail">
                            <div class="deposit-detail-label">
                                {{ __('Payment Method') }}
                            </div>
                            <div class="deposit-detail-value">
                                @if(!empty($deposit->transaction->payment_method))
                                    {{ $deposit->transaction->payment_method }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        <div class="deposit-detail">
                            <div class="deposit-detail-label">
                                {{ __('Transaction ID') }}
                            </div>
                            <div class="deposit-detail-value">
                                @if(!empty($deposit->transaction->transaction_id))
                                    {{ $deposit->transaction->transaction_id }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        <div class="deposit-detail">
                            <div class="deposit-detail-label">
                                {{ __('Serial No') }}
                            </div>
                            <div class="deposit-detail-value">
                                #{{ $deposit->id }}
                            </div>
                        </div>

                    </div>

                    <div class="deposit-status-wrap">

                        <span class="deposit-status-badge {{ \App\Constants\DepositStatus::color($deposit->status) }}">
                            <span style="width:6px;height:6px;border-radius:50%;background:currentColor;"></span>
                            <span class="deposit-status">
                                {{ strtolower($deposit->status) }}
                            </span>
                        </span>

                        @if($deposit->isUnpaid())
                            <a
                                href="{{ route('user.deposit.pay', ['id' => $deposit->id]) }}"
                                class="pay-now"
                            >
                                {{ __('Pay Now') }}
                                <span>→</span>
                            </a>
                        @endif

                    </div>

                </div>

            @empty

                <div class="empty-deposit">
                    <div class="empty-icon">৳</div>
                    <strong>{{ __('No deposits found') }}</strong>
                    <span>{{ __('Your wallet deposit history will appear here.') }}</span>
                </div>

            @endforelse

        </div>

        @if($deposits->lastPage() > 1)
            <div class="pagination-wrap">
                {{ $deposits->links('pagination') }}
            </div>
        @endif

    </section>

</div>

@endsection

@push('script')
    @include('scripts.user.addfunds')
@endpush