@extends('layouts.app')

@section('title')
    {{ __('Spin & Win') }} - {{ $settings->site_title ?? 'Topup' }}
@endsection

@section('content')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap"
      rel="stylesheet">

<style>
html,
body {
    max-width: 100%;
    overflow-x: hidden !important;
}

.spin-page-wrapper {
    width: 100%;
    min-height: calc(100vh - 60px);
    padding: 35px 14px 100px;
    display: flex;
    justify-content: center;
    align-items: center;
    background:
        radial-gradient(circle at 8% 12%, rgba(255,166,0,.12), transparent 28%),
        radial-gradient(circle at 92% 88%, rgba(232,93,0,.10), transparent 30%),
        linear-gradient(135deg,#fffaf3,#ffffff 50%,#fff7ed);
    font-family: 'Poppins','Hind Siliguri',sans-serif;
    box-sizing: border-box;
}

.spin-page-wrapper *,
.spin-page-wrapper *::before,
.spin-page-wrapper *::after {
    box-sizing: border-box;
}

/* MAIN CARD */

.premium-card {
    position: relative;
    width: 100%;
    max-width: 480px;
    padding: 32px 28px 27px !important;
    background: rgba(255,255,255,.97);
    border: 1px solid rgba(255,166,0,.18);
    border-radius: 28px;
    box-shadow:
        0 25px 70px rgba(99,54,8,.13),
        0 5px 20px rgba(255,132,0,.08);
    overflow: hidden;
}

.premium-card::before {
    content: '';
    position: absolute;
    width: 220px;
    height: 220px;
    right: -125px;
    top: -125px;
    border-radius: 50%;
    border: 40px solid rgba(255,166,0,.07);
    pointer-events: none;
}

.premium-card::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 180px;
    left: -115px;
    bottom: -110px;
    border-radius: 50%;
    border: 35px solid rgba(232,93,0,.055);
    pointer-events: none;
}

/* CLOSE */

.modern-close-btn {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fff7ed;
    color: #c26a13;
    text-decoration: none !important;
    z-index: 50;
    transition: .2s ease;
}

.modern-close-btn:hover {
    background: #ffedd5;
    color: #9a4e00;
    transform: rotate(90deg);
}

/* HEADER */

.spin-heading {
    position: relative;
    z-index: 2;
    text-align: center;
    margin-bottom: 22px;
}

.spin-heading .mini-title {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 13px;
    border-radius: 30px;
    background: #fff4df;
    color: #d87500;
    border: 1px solid rgba(216,117,0,.12);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
}

.spin-heading h1 {
    margin: 11px 0 4px;
    color: #24160d;
    font-size: 28px;
    line-height: 1.15;
    font-weight: 900;
    letter-spacing: -.7px;
}

.spin-heading h1 span {
    color: #e85d00;
}

.spin-heading p {
    margin: 0;
    color: #9a8d83;
    font-size: 11px;
}

/* WHEEL */

.wheel-area {
    position: relative;
    width: 350px;
    height: 350px;
    max-width: 100%;
    margin: 5px auto 25px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.wheel-outer-wrapper {
    position: relative;
    width: 350px;
    height: 350px;
    max-width: 100%;
    border-radius: 50%;
    padding: 8px;
    background: linear-gradient(145deg,#713000,#d87500);
    box-shadow:
        0 18px 40px rgba(99,54,8,.25),
        inset 0 0 20px rgba(255,255,255,.14);
    user-select: none;
    -webkit-user-select: none;
    touch-action: none;
}

.wheel-outer-wrapper::before {
    content: '';
    position: absolute;
    inset: -5px;
    z-index: -1;
    border-radius: 50%;
    background: conic-gradient(
        #ff9d00,
        #ffd54a,
        #e85d00,
        #ffb300,
        #ff7a00,
        #ffd54a,
        #ff9d00
    );
    filter: blur(7px);
    opacity: .45;
}

#wheel {
    position: relative;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    overflow: hidden;
    transform: rotate(0deg);
    transition: transform 4.5s cubic-bezier(.15,.85,.15,1);
    backface-visibility: hidden;
    transform-style: preserve-3d;
}

#wheel svg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
}

/* POINTER */

.premium-pointer {
    position: absolute;
    top: -12px;
    left: 50%;
    width: 0;
    height: 0;
    transform: translateX(-50%);
    border-left: 17px solid transparent;
    border-right: 17px solid transparent;
    border-top: 30px solid #e85d00;
    filter: drop-shadow(0 5px 8px rgba(232,93,0,.4));
    z-index: 30;
}

.premium-pointer::after {
    content: '';
    position: absolute;
    left: -7px;
    top: -29px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #ffb300;
}

/* CENTER */

.premium-center-pin {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 40px;
    height: 40px;
    transform: translate(-50%,-50%);
    border-radius: 50%;
    background: radial-gradient(circle at 30% 25%,#fff,#ffd98a);
    border: 5px solid #fff;
    box-shadow:
        0 5px 15px rgba(0,0,0,.3),
        inset 0 -3px 5px rgba(0,0,0,.15);
    z-index: 25;
}

/* SLICE TEXT */

.absolute-slice-content {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    pointer-events: none;
    z-index: 8;
}

.slice-badge {
    margin-top: 46px;
    max-width: 95px;
    overflow: hidden;
    color: #38200e;
    font-family: 'Poppins',sans-serif;
    font-size: 11px;
    line-height: 1.1;
    font-weight: 900;
    text-align: center;
    white-space: nowrap;
    text-overflow: ellipsis;
    text-shadow: 0 1px 2px rgba(255,255,255,.8);
    transform: rotate(90deg);
}

/* SPIN BUTTON */

.premium-spin-btn {
    position: relative;
    z-index: 3;
    width: 100%;
    min-height: 55px;
    border: 0 !important;
    border-radius: 14px !important;
    color: #fff !important;
    background:
        linear-gradient(135deg,#ff9d00,#e85d00) !important;
    box-shadow:
        0 12px 28px rgba(232,93,0,.24);
    font-family: 'Poppins','Hind Siliguri',sans-serif;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: .4px;
    transition: .25s ease;
}

.premium-spin-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow:
        0 16px 35px rgba(232,93,0,.32);
}

.premium-spin-btn:active:not(:disabled) {
    transform: translateY(0);
}

.premium-spin-btn:disabled {
    opacity: .7;
    cursor: not-allowed;
    box-shadow: none;
}

/* EMPTY */

.spin-empty {
    position: relative;
    z-index: 2;
    text-align: center;
    padding: 35px 10px;
}

.spin-empty-icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fff4df;
    color: #e85d00;
    font-size: 27px;
}

.spin-empty h4 {
    margin: 0 0 6px;
    color: #2b1a0e;
    font-weight: 800;
}

.spin-empty p {
    margin: 0;
    color: #9b8c81;
    font-size: 11px;
}

/* FOOTER */

.spin-footer {
    position: relative;
    z-index: 2;
    margin-top: 17px;
    color: #aaa09a;
    font-size: 10px;
    text-align: center;
    letter-spacing: .3px;
}

.spin-footer strong {
    color: #d87500;
}

/* SWEET ALERT */

.swal-btn-green {
    background: #28a745 !important;
    color: #fff !important;
    border: 0 !important;
    box-shadow: 0 5px 14px rgba(40,167,69,.25) !important;
}

.swal-btn-red {
    background: #dc3545 !important;
    color: #fff !important;
    border: 0 !important;
    box-shadow: 0 5px 14px rgba(220,53,69,.22) !important;
}

/* MOBILE */

@media (max-width: 480px) {

    .spin-page-wrapper {
        padding: 22px 10px 90px;
    }

    .premium-card {
        padding: 30px 17px 25px !important;
        border-radius: 23px;
    }

    .wheel-area,
    .wheel-outer-wrapper {
        width: 300px;
        height: 300px;
    }

    .slice-badge {
        margin-top: 40px;
        max-width: 78px;
        font-size: 9px;
    }

    .premium-pointer {
        top: -10px;
    }

    .spin-heading h1 {
        font-size: 25px;
    }
}

@media (max-width: 350px) {

    .wheel-area,
    .wheel-outer-wrapper {
        width: 270px;
        height: 270px;
    }

    .slice-badge {
        margin-top: 35px;
        max-width: 70px;
        font-size: 8px;
    }
}
</style>


<div class="spin-page-wrapper">

    <div class="premium-card">

        <a href="{{ route('home') }}"
           class="modern-close-btn"
           aria-label="Close">
            <i class="fas fa-times"></i>
        </a>


        <div class="spin-heading">

            <div class="mini-title">
                <i class="fas fa-gift"></i>
                {{ __('Lucky Spin') }}
            </div>

            <h1>
                {{ __('Spin') }}
                <span>&amp; {{ __('Win') }}</span>
            </h1>

            <p>
                {{ __('Try your luck and win exciting rewards') }}
            </p>

        </div>


        @php

            $spinItemCount =
                is_countable($spinItems)
                    ? count($spinItems)
                    : 0;

            $modernColors = [
                '#FFB84D',
                '#FFD166',
                '#FF8A65',
                '#F6BD60',
                '#F7A072',
                '#FFD166',
                '#FF9F43',
                '#F8C471',
                '#FFB347',
                '#F5B041',
                '#FFCC80',
                '#FF9D00'
            ];

        @endphp


        @if($spinItemCount > 0)

            <div class="wheel-area">

                <div class="wheel-outer-wrapper">

                    <div class="premium-pointer"></div>

                    <div class="premium-center-pin"></div>

                    <div id="wheel">

                        <svg viewBox="0 0 320 320"
                             xmlns="http://www.w3.org/2000/svg">

                            @foreach($spinItems as $index => $item)

                                @php

                                    $angle =
                                        360 / $spinItemCount;

                                    $rotation =
                                        $index * $angle;

                                    $itemColor =
                                        !empty($item->bg_color)
                                            ? $item->bg_color
                                            : $modernColors[
                                                $index %
                                                count($modernColors)
                                            ];

                                    $endX =
                                        160 +
                                        (
                                            160 *
                                            sin(
                                                deg2rad($angle)
                                            )
                                        );

                                    $endY =
                                        160 -
                                        (
                                            160 *
                                            cos(
                                                deg2rad($angle)
                                            )
                                        );

                                    $largeArc =
                                        $angle > 180
                                            ? 1
                                            : 0;

                                @endphp


                                <g
                                    transform="rotate(
                                        {{ $rotation }}
                                        160
                                        160
                                    )"
                                >

                                    <path
                                        d="M160,160
                                           L160,0
                                           A160,160 0
                                           {{ $largeArc }},1
                                           {{ $endX }},{{ $endY }}
                                           Z"
                                        fill="{{ $itemColor }}"
                                        stroke="#ffffff"
                                        stroke-width="2.5"
                                    />

                                </g>

                            @endforeach

                        </svg>


                        @foreach($spinItems as $index => $item)

                            @php

                                $angle =
                                    360 / $spinItemCount;

                                $textRotation =
                                    ($index * $angle)
                                    +
                                    ($angle / 2);

                            @endphp


                            <div
                                class="absolute-slice-content"
                                style="
                                    transform:
                                    rotate({{ $textRotation }}deg);
                                "
                            >

                                <div class="slice-badge">

                                    {{ $item->name ?? __('Reward') }}

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>


            <button
                type="button"
                id="spin-btn"
                class="btn btn-lg premium-spin-btn"
            >

                <i class="fas fa-sync-alt me-2"></i>

                {{ __('SPIN NOW') }}

            </button>


        @else


            <div class="spin-empty">

                <div class="spin-empty-icon">

                    <i class="fas fa-gift"></i>

                </div>

                <h4>
                    {{ __('No Spin Items Available') }}
                </h4>

                <p>
                    {{ __('Please try again later.') }}
                </p>

            </div>


        @endif


        <div class="spin-footer">

            {{ __('Developed By') }}

            <strong>
            Dev Asraful
            </strong>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


@if($spinItemCount > 0)

<script>

$(document).ready(function () {

    let isSpinning = false;

    const spinItems = @json($spinItems);

    const itemCount = spinItems.length;

    if (!itemCount) {
        return;
    }

    const sliceAngle = 360 / itemCount;


    /*
     * SPIN BUTTON
     */

    $('#spin-btn').on('click', function () {

        if (isSpinning) {
            return;
        }

        isSpinning = true;

        const button = $(this);

        button
            .prop('disabled', true)
            .html(
                '<i class="fas fa-spinner fa-spin me-2"></i>SPINNING...'
            );


        $.ajax({

            url: "{{ route('user.spin.play') }}",

            type: "POST",

            data: {
                _token: "{{ csrf_token() }}"
            },


            success: function (response) {

                if (!response || !response.status) {

                    Swal.fire({

                        title: 'Oops!',

                        text:
                            response &&
                            response.message
                                ? response.message
                                : 'কিছু একটা ভুল হয়েছে!',

                        icon: 'error',

                        confirmButtonText: 'ঠিক আছে'

                    });


                    button
                        .prop('disabled', false)
                        .html(
                            '<i class="fas fa-sync-alt me-2"></i>SPIN NOW'
                        );

                    isSpinning = false;

                    return;
                }


                const winnerIndex =
                    spinItems.findIndex(function (item) {

                        return String(item.id) ===
                               String(response.winner_id);

                    });


                if (winnerIndex < 0) {

                    Swal.fire({

                        title: 'Error',

                        text:
                            'Winner item could not be found.',

                        icon: 'error',

                        confirmButtonText: 'OK'

                    });


                    button
                        .prop('disabled', false)
                        .html(
                            '<i class="fas fa-sync-alt me-2"></i>SPIN NOW'
                        );

                    isSpinning = false;

                    return;
                }


                const baseRotations = 6 * 360;


                const stopAngle =
                    360 -
                    (winnerIndex * sliceAngle) -
                    (sliceAngle / 2);


                const finalTargetAngle =
                    baseRotations +
                    stopAngle;


                $('#wheel').css(
                    'transform',
                    'rotate(' +
                    finalTargetAngle +
                    'deg)'
                );


                setTimeout(function () {

                    const message =
                        response.message ||
                        'Congratulations!';


                    const isLoss =
                        message
                            .toLowerCase()
                            .includes('better luck');


                    if (
                        response.checkout_available &&
                        response.checkout_url
                    ) {


                        Swal.fire({

                            title: 'অভিনন্দন!',

                            text: message,

                            icon: 'success',

                            confirmButtonText:
                                'পুরস্কার নিন',

                            showCancelButton: true,

                            cancelButtonText:
                                'Cancel',

                            customClass: {

                                confirmButton:
                                    'btn btn-success swal-btn-green px-4',

                                cancelButton:
                                    'btn btn-danger swal-btn-red px-4 ms-2'

                            },

                            buttonsStyling: false

                        }).then(function (result) {

                            if (result.isConfirmed) {

                                window.location.href =
                                    response.checkout_url;

                            } else {

                                window.location.reload();

                            }

                        });


                    } else {


                        Swal.fire({

                            title:
                                isLoss
                                    ? 'Oops!'
                                    : 'Congratulations!',

                            text: message,

                            icon:
                                isLoss
                                    ? 'info'
                                    : 'success',

                            confirmButtonText:
                                'ঠিক আছে'

                        }).then(function () {

                            window.location.reload();

                        });

                    }


                    isSpinning = false;


                }, 4600);


            },


            error: function (xhr) {

                let errorMsg =
                    'কিছু একটা ভুল হয়েছে!';


                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {

                    errorMsg =
                        xhr.responseJSON.message;

                }


                Swal.fire({

                    title: 'দুঃখিত!',

                    text: errorMsg,

                    icon: 'error',

                    confirmButtonText:
                        'ঠিক আছে'

                });


                button
                    .prop('disabled', false)
                    .html(
                        '<i class="fas fa-sync-alt me-2"></i>SPIN NOW'
                    );


                isSpinning = false;

            }

        });

    });

});

</script>

@endif

@endsection