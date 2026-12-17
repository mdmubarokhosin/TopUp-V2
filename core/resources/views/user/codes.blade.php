@extends('layouts.app')

@section('title')
    {{ __('My Codes') }} - {{ $settings->site_title }}
@endsection

@section('content')

<style>
    .mango-codes-page {
        min-height: calc(100vh - 80px);
        padding: 45px 18px 60px;
        position: relative;
        overflow: hidden;

        background:
            radial-gradient(
                circle at 8% 10%,
                rgba(75, 56, 208, .12),
                transparent 28%
            ),
            radial-gradient(
                circle at 92% 90%,
                rgba(75, 56, 208, .10),
                transparent 30%
            ),
            linear-gradient(
                135deg,
                #f6f5fc 0%,
                #ffffff 50%,
                #f0efff 100%
            );
    }

    .mango-codes-page::before {
        content: "";
        position: absolute;
        width: 330px;
        height: 330px;
        top: -180px;
        left: -130px;
        border-radius: 50%;
        border: 50px solid rgba(75, 56, 208, .055);
        pointer-events: none;
    }

    .mango-codes-page::after {
        content: "";
        position: absolute;
        width: 400px;
        height: 400px;
        right: -210px;
        bottom: -220px;
        border-radius: 50%;
        border: 60px solid rgba(75, 56, 208, .05);
        pointer-events: none;
    }

    .mango-codes-container {
        width: 100%;
        max-width: 1050px;
        margin: auto;
        position: relative;
        z-index: 2;
    }

    /* HEADER */

    .mango-codes-header {
        position: relative;
        overflow: hidden;

        padding: 30px 32px;
        margin-bottom: 20px;

        border-radius: 22px;

        color: #fff;

        background:
            radial-gradient(
                circle at 90% 10%,
                rgba(116, 97, 225, .25),
                transparent 25%
            ),
            linear-gradient(
                135deg,
                #231668,
                #372796 48%,
                #4B38D0
            );

        box-shadow:
            0 15px 35px rgba(35, 22, 104, .15);
    }

    .mango-codes-header::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: -100px;
        top: -130px;
        border-radius: 50%;
        border: 35px solid rgba(255,255,255,.08);
    }

    .mango-codes-header-content {
        position: relative;
        z-index: 2;
    }

    .mango-codes-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 6px 12px;
        margin-bottom: 12px;

        border: 1px solid rgba(255,255,255,.25);
        border-radius: 999px;

        background: rgba(255,255,255,.09);

        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .mango-codes-badge svg {
        width: 14px;
        height: 14px;
    }

    .mango-codes-title {
        margin: 0;

        font-size: 34px;
        line-height: 1.1;
        font-weight: 900;
        letter-spacing: -.8px;
    }

    .mango-codes-description {
        margin: 8px 0 0;

        max-width: 600px;

        color: rgba(255,255,255,.82);

        font-size: 13px;
        line-height: 1.6;
    }

    /* MAIN CARD */

    .mango-codes-card {
        overflow: hidden;

        border: 1px solid rgba(75, 56, 208, .15);
        border-radius: 22px;

        background: #fff;

        box-shadow:
            0 15px 40px rgba(35, 22, 104, .08);
    }

    .mango-codes-card-head {
        min-height: 68px;

        padding: 15px 20px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        border-bottom: 1px solid #e8e6f5;
    }

    .mango-codes-card-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .mango-codes-icon {
        width: 38px;
        height: 38px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 11px;

        color: #4B38D0;
        background: #efecfd;
    }

    .mango-codes-icon svg {
        width: 19px;
        height: 19px;
    }

    .mango-codes-card-title strong {
        display: block;

        color: #110e24;

        font-size: 14px;
        font-weight: 850;
    }

    .mango-codes-card-title small {
        display: block;

        margin-top: 2px;

        color: #8b87a1;

        font-size: 10px;
    }

    .mango-code-count {
        padding: 6px 10px;

        border-radius: 999px;

        background: #efecfd;
        color: #4B38D0;

        font-size: 10px;
        font-weight: 800;
    }

    /* REDEEM */

    .mango-redeem-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        padding: 9px 14px;

        margin-left: 10px;

        border-radius: 10px;

        color: #fff !important;
        background: linear-gradient(135deg, #7461e1, #4B38D0);

        text-decoration: none !important;

        font-size: 11px;
        font-weight: 800;

        box-shadow: 0 7px 16px rgba(75, 56, 208, .25);

        transition: .18s ease;
    }

    .mango-redeem-button:hover {
        transform: translateY(-1px);
        filter: brightness(1.04);
    }

    .mango-redeem-button svg {
        width: 14px;
        height: 14px;
    }

    /* CODE ITEM */

    .mango-code-item {
        margin: 16px;

        padding: 18px;

        border: 1px solid #e8e6f5;
        border-radius: 16px;

        background: #fdfcff;

        transition: .18s ease;
    }

    .mango-code-item:hover {
        border-color: #a89cf0;

        box-shadow:
            0 8px 22px rgba(35, 22, 104, .06);
    }

    .mango-code-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;

        margin-bottom: 15px;
    }

    .mango-code-info {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 10px;

        width: 100%;
    }

    .mango-info-box {
        padding: 11px 12px;

        border: 1px solid #e8e6f5;
        border-radius: 11px;

        background: #fff;
    }

    .mango-info-box span {
        display: block;

        margin-bottom: 4px;

        color: #8b87a1;

        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .mango-info-box strong {
        display: block;

        color: #1a1633;

        font-size: 12px;
        font-weight: 800;
    }

    /* STATUS */

    .mango-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding: 6px 9px;

        border-radius: 999px;

        background: #efecfd;
        color: #4B38D0;

        font-size: 10px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .mango-status-dot {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background: currentColor;
    }

    /* VOUCHER */

    .mango-voucher-label {
        display: flex;
        align-items: center;
        gap: 7px;

        margin-bottom: 7px;

        color: #1a1633;

        font-size: 11px;
        font-weight: 850;
    }

    .mango-voucher-label svg {
        width: 15px;
        height: 15px;

        color: #4B38D0;
    }

    .mango-voucher {
        padding: 13px;

        border: 1px dashed #bbaef2;
        border-radius: 11px;

        background: #f7f6fe;

        color: #38299d;

        font-size: 12px;
        line-height: 1.8;

        word-break: break-word;
    }

    /* COPY */

    .mango-copy-button {
        margin-top: 10px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        padding: 8px 13px;

        border: 1px solid #d2ccf7;
        border-radius: 9px;

        background: #fff;
        color: #4B38D0;

        cursor: pointer;

        font-size: 10px;
        font-weight: 800;

        transition: .18s ease;
    }

    .mango-copy-button:hover {
        background: #f4f2fd;
        border-color: #a89cf0;
    }

    .mango-copy-button svg {
        width: 14px;
        height: 14px;
    }

    /* PAY */

    .mango-pay-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        margin-left: 7px;

        padding: 7px 11px;

        border-radius: 8px;

        color: #fff !important;
        background: linear-gradient(135deg, #7461e1, #4B38D0);

        text-decoration: none !important;

        font-size: 10px;
        font-weight: 800;
    }

    /* EMPTY */

    .mango-empty {
        padding: 70px 20px;

        text-align: center;
    }

    .mango-empty-icon {
        width: 60px;
        height: 60px;

        margin: 0 auto 13px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 17px;

        color: #4B38D0;
        background: #efecfd;
    }

    .mango-empty-icon svg {
        width: 25px;
        height: 25px;
    }

    .mango-empty h3 {
        margin: 0;

        color: #1a1633;

        font-size: 15px;
        font-weight: 850;
    }

    .mango-empty p {
        margin: 5px 0 15px;

        color: #8b87a1;

        font-size: 11px;
    }

    .mango-order-button {
        display: inline-flex;

        padding: 9px 15px;

        border-radius: 10px;

        color: #fff !important;
        background: linear-gradient(135deg, #7461e1, #4B38D0);

        text-decoration: none !important;

        font-size: 11px;
        font-weight: 800;
    }

    /* RESPONSIVE */

    @media(max-width:700px) {

        .mango-codes-page {
            padding: 25px 12px 40px;
        }

        .mango-codes-header {
            padding: 25px 22px;
        }

        .mango-codes-title {
            font-size: 28px;
        }

        .mango-codes-card-head {
            align-items: flex-start;
            gap: 10px;
            flex-wrap: wrap;
        }

        .mango-code-info {
            grid-template-columns: 1fr 1fr;
        }

        .mango-code-top {
            flex-direction: column;
        }

        .mango-redeem-button {
            margin-left: 0;
        }
    }

    @media(max-width:430px) {

        .mango-code-info {
            grid-template-columns: 1fr;
        }

        .mango-code-item {
            margin: 10px;
            padding: 13px;
        }
    }
</style>


<div class="mango-codes-page">

    <div class="mango-codes-container">

        {{-- HEADER --}}
        <div class="mango-codes-header">

            <div class="mango-codes-header-content">

                <div class="mango-codes-badge">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M7 8h10"/>
                        <path d="M7 12h6"/>
                        <path d="M7 16h4"/>

                    </svg>

                    {{ __('Code History') }}

                </div>

                <h1 class="mango-codes-title">
                    {{ __('My Codes') }}
                </h1>

                <p class="mango-codes-description">
                    {{ __('View and manage all your purchased top-up codes in one place.') }}
                </p>

            </div>

        </div>


        {{-- MAIN CARD --}}
        <div class="mango-codes-card">

            <div class="mango-codes-card-head">

                <div class="mango-codes-card-title">

                    <div class="mango-codes-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path d="M8 7h8"/>
                            <path d="M8 11h8"/>
                            <path d="M8 15h5"/>

                        </svg>

                    </div>

                    <div>

                        <strong>
                            {{ __('Your Codes') }}
                        </strong>

                        <small>
                            {{ __('Your purchased top-up code history') }}
                        </small>

                    </div>

                </div>


                <div style="display:flex;align-items:center;">

                    <span class="mango-code-count">
                        {{ $codes->total() }} {{ __('Records') }}
                    </span>

                    <a
                        href="https://shop.garena.my/app/100067/idlogin"
                        target="_blank"
                        class="mango-redeem-button"
                    >

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <path d="M5 12h14"/>
                            <path d="m13 6 6 6-6 6"/>

                        </svg>

                        {{ __('Redeem Code') }}

                    </a>

                </div>

            </div>


            @forelse ($codes as $order)

                <div class="mango-code-item">

                    <div class="mango-code-top">

                        <div class="mango-code-info">

                            <div class="mango-info-box">

                                <span>
                                    {{ __('Serial No') }}
                                </span>

                                <strong>
                                    #{{ $order->id }}
                                </strong>

                            </div>


                            <div class="mango-info-box">

                                <span>
                                    {{ __('Date') }}
                                </span>

                                <strong>
                                    {{ custom_date($order) }}
                                </strong>

                            </div>


                            <div class="mango-info-box">

                                <span>
                                    {{ __('Package') }}
                                </span>

                                <strong>

                                    @if (!empty($order->variation->title))
                                        {{ $order->variation->title }}
                                    @else
                                        -
                                    @endif

                                </strong>

                            </div>


                            <div class="mango-info-box">

                                <span>
                                    {{ __('Price') }}
                                </span>

                                <strong>
                                    {{ price($order->amount) }}
                                </strong>

                            </div>


                            <div class="mango-info-box">

                                <span>
                                    {{ __('Status') }}
                                </span>

                                <strong>

                                    <span class="mango-status">

                                        <span class="mango-status-dot"></span>

                                        {{ strtolower($order->status) }}

                                    </span>

                                    @if ($order->isPending())

                                        <a
                                            href="{{ route('user.order.pay', ['id' => $order->id]) }}"
                                            class="mango-pay-button"
                                        >
                                            {{ __('Pay Now') }}
                                        </a>

                                    @endif

                                </strong>

                            </div>

                        </div>

                    </div>


                    @if (!empty($order->voucher_code))

                        <div class="mango-voucher-label">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="M7 9h10"/>
                                <path d="M7 13h6"/>

                            </svg>

                            {{ __('Your Code') }}

                        </div>


                        <div
                            class="mango-voucher"
                            id="voucher-{{ $order->id }}"
                        >
                            {!! implode(' <br>', explode(',', $order->voucher_code)) !!}
                        </div>


                        <button
                            type="button"
                            class="mango-copy-button"
                            data-text="{{ $order->voucher_code }}"
                            onclick="copyMangoCode(this)"
                        >

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <rect x="9" y="9" width="11" height="11" rx="2"/>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>

                            </svg>

                            <span>
                                {{ __('Copy Code') }}
                            </span>

                        </button>

                    @endif

                </div>

            @empty

                <div class="mango-empty">

                    <div class="mango-empty-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path d="M6 3h12v18H6z"/>
                            <path d="M9 7h6"/>
                            <path d="M9 11h6"/>
                            <path d="M9 15h4"/>

                        </svg>

                    </div>

                    <h3>
                        {{ __('No codes found') }}
                    </h3>

                    <p>
                        {{ __('Your purchased codes will appear here.') }}
                    </p>

                    <a
                        href="../?#topup"
                        class="mango-order-button"
                    >
                        {{ __('Order Now') }}
                    </a>

                </div>

            @endforelse


            @if ($codes->lastPage() > 1)

                <div style="padding:15px;text-align:center;border-top:1px solid #e8e6f5;">
                    {{ $codes->links('pagination') }}
                </div>

            @endif

        </div>

    </div>

</div>


@endsection


@push('script')

@include('scripts.user.common')

<script>

function copyMangoCode(button) {

    const text = button.getAttribute('data-text');

    if (!text) return;

    navigator.clipboard.writeText(text).then(function () {

        const span = button.querySelector('span');

        if (!span) return;

        const oldText = span.innerText;

        span.innerText = 'Copied!';

        setTimeout(function () {
            span.innerText = oldText;
        }, 1500);

    }).catch(function () {

        const textarea = document.createElement('textarea');

        textarea.value = text;

        document.body.appendChild(textarea);

        textarea.select();

        document.execCommand('copy');

        textarea.remove();

        const span = button.querySelector('span');

        if (span) {

            const oldText = span.innerText;

            span.innerText = 'Copied!';

            setTimeout(function () {
                span.innerText = oldText;
            }, 1500);

        }

    });

}

</script>

@endpush