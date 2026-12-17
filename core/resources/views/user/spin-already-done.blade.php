@extends('layouts.app')

@section('content')
<!-- font-awesome & Google Fonts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    html, body {
        max-width: 100vw;
        overflow-x: hidden;
    }

    .spin-page-wrapper {
        font-family: 'Plus Jakarta Sans', 'Hind Siliguri', sans-serif;
        background: linear-gradient(135deg, #f3e8ff 0%, #e0e7ff 100%);
        min-height: calc(100vh - 60px);
        padding: 40px 20px 100px 20px !important;
        position: relative;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Modern Background Grid Pattern Overlay */
    .spin-page-wrapper::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(rgba(99, 102, 241, 0.15) 1.5px, transparent 1.5px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .premium-card {
        border-radius: 32px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow: 0 20px 50px rgba(99, 102, 241, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.7);
        overflow: hidden;
        width: 100%;
        max-width: 400px;
        padding: 40px 30px 30px 30px !important;
        margin: 0 auto;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .modern-close-btn {
        top: 20px;
        right: 20px;
        width: 36px;
        height: 36px;
        background-color: rgba(0, 0, 0, 0.04);
        color: #4b5563;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 25;
        font-size: 14px;
    }
    .modern-close-btn:hover {
        background-color: rgba(99, 102, 241, 0.1);
        color: #4f46e5;
        transform: rotate(90deg);
    }

    .done-icon-wrap {
        width: 80px;
        height: 80px;
        margin: 10px auto 24px auto;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        animation: pulseAnimation 2s infinite alternate;
    }
    .done-icon-wrap i {
        font-size: 32px;
        color: #fff;
    }

    @keyframes pulseAnimation {
        0% { transform: scale(1); box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3); }
        100% { transform: scale(1.05); box-shadow: 0 10px 30px rgba(79, 70, 229, 0.5); }
    }

    .reward-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        font-weight: 600;
        font-size: 14px;
        padding: 12px 20px;
        border-radius: 16px;
        margin: 8px 0 24px 0;
        width: 100%;
        box-sizing: border-box;
    }
    
    .reward-pill.loss {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .countdown-box {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        color: #fff;
        border-radius: 20px;
        padding: 16px 20px;
        margin-bottom: 24px;
        box-shadow: inset 0 2px 4px rgba(255, 255, 255, 0.05);
    }
    .countdown-box .label {
        font-size: 13px;
        opacity: 0.8;
        margin-bottom: 6px;
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    .countdown-box .timer {
        font-size: 26px;
        font-weight: 700;
        letter-spacing: 1.5px;
        font-variant-numeric: tabular-nums;
        background: linear-gradient(to right, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .premium-spin-btn {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        border: none;
        border-radius: 18px;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: 0.3px;
        padding: 14px 0 !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 25px rgba(79, 70, 229, 0.25);
        color: #fff;
    }
    .premium-spin-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(79, 70, 229, 0.4);
        color: #fff;
    }
    .premium-spin-btn:active {
        transform: translateY(0);
    }

    nav.fixed-bottom, div.fixed-bottom, .bottom-nav, .footer-menu {
        bottom: 0 !important;
        position: fixed !important;
        z-index: 99999 !important;
    }
</style>

<div class="spin-page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 text-center" style="position: relative; z-index: 5;">

                <div class="card premium-card">

                    <a href="{{ route('home') }}" class="modern-close-btn position-absolute" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </a>

                    <div class="done-icon-wrap">
                        <i class="fas fa-check"></i>
                    </div>

                    <h4 class="fw-bold text-dark text-center mb-2" style="font-size: 19px; letter-spacing: 0.3px;">
                        আজকের ফ্রি স্পিন সম্পন্ন হয়েছে
                    </h4>

                    @if ($wonItem)
                        @if ($wonItem->type === 'loss')
                            <div class="reward-pill loss">
                                <i class="fas fa-heart-broken"></i>
                                Better Luck Next Time!
                            </div>
                        @else
                            <div class="reward-pill">
                                <i class="fas fa-trophy"></i>
                                <span>আপনি জিতেছেন: <strong>{{ $wonItem->name }}</strong></span>
                                @if ($spinLog->is_claimed ?? false)
                                    <span style="color:#16a34a; font-size: 12px;" class="ms-1">(অর্ডার সম্পন্ন ✅)</span>
                                @endif
                            </div>
                        @endif
                    @else
                        <p class="text-muted small mb-4">আপনি আজকে আপনার ফ্রি স্পিনটি ব্যবহার করে ফেলেছেন।</p>
                    @endif

                    <div class="countdown-box">
                        <div class="label">পরবর্তী ফ্রি স্পিন পাওয়া যাবে</div>
                        <div class="timer" id="spin-countdown">--:--:--</div>
                    </div>

                    <a href="{{ route('home') }}" class="btn btn-lg text-white w-100 premium-spin-btn">
                        <i class="fas fa-house me-2"></i>হোমে ফিরে যান
                    </a>

                    <small class="text-muted text-center mt-4 d-block" style="letter-spacing: 0.5px; font-size: 11px; opacity: 0.8;">
                        Developed By <span class="fw-semibold text-dark">Arcbyte Studio</span>
                    </small>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var nextSpinAt = new Date("{{ $nextSpinAt->toIso8601String() }}").getTime();
    var el = document.getElementById('spin-countdown');

    function tick() {
        var now = new Date().getTime();
        var diff = nextSpinAt - now;

        if (diff <= 0) {
            el.textContent = 'এখনই পাওয়া যাচ্ছে!';
            el.style.background = 'none';
            el.style.webkitTextFillColor = '#42bb6e'; // Green text when ready
            clearInterval(timer);
            return;
        }

        var h = Math.floor(diff / (1000 * 60 * 60));
        var m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        var s = Math.floor((diff % (1000 * 60)) / 1000);

        el.textContent =
            String(h).padStart(2, '0') + ':' +
            String(m).padStart(2, '0') + ':' +
            String(s).padStart(2, '0');
    }

    tick();
    var timer = setInterval(tick, 1000);
})();
</script>
@endsection
