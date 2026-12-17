@extends('layouts.app')

@section('title')
    {{ __('Login') }} {{ __('-') }} {{ $settings->site_title }}
@endsection

@section('content')

<style>
    /* =========================================================
       AstrixBD - VIP PREMIUM LOGIN THEME (#4B3ACF)
       ========================================================= */

    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

    .at-login-page,
    .at-login-page * {
        box-sizing: border-box;
        font-family: 'Inter', sans-serif !important;
    }

    .at-login-page {
        min-height: calc(100vh - 80px) !important;
        width: 100% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 45px 18px 60px !important;
        position: relative !important;
        overflow: hidden !important;
        
        /* Premium Subtle Gradient Background */
        background:
            radial-gradient(circle at 10% 10%, rgba(75, 58, 207, 0.12), transparent 35%),
            radial-gradient(circle at 90% 90%, rgba(75, 58, 207, 0.08), transparent 35%),
            linear-gradient(135deg, #f5f6ff 0%, #ffffff 50%, #f0f2ff 100%) !important;
    }

    /* Background Animation for Extreme VIP Feel */
    @keyframes floatShapes {
        0% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
        100% { transform: translateY(0) rotate(0deg); }
    }

    .at-login-page::before {
        content: "" !important;
        position: absolute !important;
        width: 350px !important;
        height: 350px !important;
        top: -180px !important;
        left: -130px !important;
        border-radius: 50% !important;
        border: 50px solid rgba(75, 58, 207, 0.05) !important;
        pointer-events: none !important;
        animation: floatShapes 15s ease-in-out infinite !important;
    }

    .at-login-page::after {
        content: "" !important;
        position: absolute !important;
        width: 450px !important;
        height: 450px !important;
        right: -210px !important;
        bottom: -220px !important;
        border-radius: 50% !important;
        border: 60px solid rgba(75, 58, 207, 0.04) !important;
        pointer-events: none !important;
        animation: floatShapes 18s ease-in-out infinite reverse !important;
    }

    .at-login-shell {
        width: 100% !important;
        max-width: 1050px !important;
        min-height: 610px !important;

        display: grid !important;
        grid-template-columns: 1.1fr 0.9fr !important; /* Slightly larger brand side */

        position: relative !important;
        z-index: 10 !important;
        overflow: hidden !important;

        border: 1px solid rgba(75, 58, 207, 0.15) !important;
        border-radius: 30px !important;

        background: #ffffff !important;

        /* Ultra Smooth Soft Shadow */
        box-shadow:
            0 30px 60px rgba(20, 15, 50, 0.08),
            0 10px 25px rgba(75, 58, 207, 0.1) !important;
    }

    /* =========================================================
       LEFT SIDE (BRANDING)
       ========================================================= */

    .at-login-brand {
        position: relative !important;
        padding: 55px 48px !important;

        display: flex !important;
        align-items: center !important;

        color: #ffffff !important;
        overflow: hidden !important;

        /* Deep VIP Purple/Indigo Gradient */
        background:
            radial-gradient(circle at 80% 20%, rgba(135, 120, 250, 0.35), transparent 30%),
            linear-gradient(145deg, #2b1f7d 0%, #4B3ACF 50%, #5d4ce6 100%) !important;
    }

    .at-login-brand::before {
        content: "" !important;
        position: absolute !important;
        width: 300px !important;
        height: 300px !important;
        right: -135px !important;
        top: -125px !important;
        border-radius: 50% !important;
        border: 45px solid rgba(255, 255, 255, 0.06) !important;
    }

    .at-login-brand::after {
        content: "" !important;
        position: absolute !important;
        width: 230px !important;
        height: 230px !important;
        left: -120px !important;
        bottom: -130px !important;
        border-radius: 50% !important;
        border: 35px solid rgba(255, 255, 255, 0.04) !important;
    }

    .at-brand-content {
        position: relative !important;
        z-index: 5 !important;
    }

    .at-badge {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;

        padding: 8px 16px !important;
        margin-bottom: 22px !important;

        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        border-radius: 999px !important;

        /* Glassmorphism Badge */
        background: rgba(255, 255, 255, 0.15) !important;
        backdrop-filter: blur(10px) !important;
        color: #ffffff !important;

        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: 1px !important;
        text-transform: uppercase !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05) !important;
    }

    .at-badge-icon {
        width: 17px !important;
        height: 17px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #ffffff !important;
    }

    .at-badge-icon svg {
        width: 17px !important;
        height: 17px !important;
    }

    .at-brand-title {
        margin: 0 !important;
        color: #ffffff !important;

        font-size: clamp(38px, 4vw, 56px) !important;
        line-height: 1.05 !important;
        font-weight: 900 !important;
        letter-spacing: -1.5px !important;
    }

    .at-brand-title span {
        color: #d8d4ff !important; /* Premium Soft Accent */
    }

    .at-brand-text {
        max-width: 420px !important;
        margin: 18px 0 32px !important;

        color: rgba(255, 255, 255, 0.85) !important;

        font-size: 14.5px !important;
        line-height: 1.7 !important;
        font-weight: 400 !important;
    }

    .at-feature-list {
        display: grid !important;
        gap: 14px !important;
        max-width: 420px !important;
    }

    .at-feature {
        display: flex !important;
        align-items: center !important;
        gap: 14px !important;

        padding: 14px 16px !important;

        border-radius: 16px !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;

        background: rgba(255, 255, 255, 0.08) !important;
        backdrop-filter: blur(12px) !important;

        /* Extreme Smooth Hover Transition */
        transition: all 0.35s cubic-bezier(0.25, 1, 0.5, 1) !important;
    }

    .at-feature:hover {
        transform: translateX(8px) scale(1.01) !important;
        background: rgba(255, 255, 255, 0.15) !important;
        border-color: rgba(255, 255, 255, 0.3) !important;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .at-feature-icon {
        width: 38px !important;
        height: 38px !important;
        min-width: 38px !important;

        display: flex !important;
        align-items: center !important;
        justify-content: center !important;

        border-radius: 12px !important;

        color: #4B3ACF !important;
        background: #ffffff !important;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
    }

    .at-feature-icon svg {
        width: 20px !important;
        height: 20px !important;
        color: #4B3ACF !important;
    }

    .at-feature strong {
        display: block !important;
        color: #ffffff !important;
        font-size: 14px !important;
        font-weight: 700 !important;
    }

    .at-feature small {
        display: block !important;
        margin-top: 3px !important;

        color: rgba(255, 255, 255, 0.75) !important;
        font-size: 12px !important;
    }

    /* =========================================================
       RIGHT SIDE (LOGIN FORM)
       ========================================================= */

    .at-login-card {
        padding: 48px clamp(25px, 5vw, 65px) !important;

        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;

        background: #ffffff !important;
    }

    .at-login-heading {
        margin-bottom: 28px !important;
    }

    .at-login-heading .mini {
        display: inline-block !important;
        margin-bottom: 10px !important;

        color: #4B3ACF !important;

        font-size: 12px !important;
        font-weight: 900 !important;
        letter-spacing: 1.5px !important;
        text-transform: uppercase !important;
    }

    .at-login-heading h1 {
        margin: 0 !important;

        color: #1a1540 !important;

        font-size: 34px !important;
        line-height: 1.15 !important;
        font-weight: 900 !important;
        letter-spacing: -0.8px !important;
    }

    .at-login-heading p {
        margin: 10px 0 0 !important;
        color: #6b7280 !important;
        font-size: 14px !important;
    }

    /* ERROR */
    .at-error {
        margin-bottom: 16px !important;
        padding: 12px 14px !important;

        border-radius: 12px !important;
        border: 1px solid #fecaca !important;
        background: #fff1f2 !important;

        color: #be123c !important;
        font-size: 13px !important;
        font-weight: 500 !important;
    }

    /* =========================================================
       INPUTS
       ========================================================= */

    .at-field {
        margin-bottom: 20px !important;
    }

    .at-field label {
        display: block !important;
        margin-bottom: 8px !important;

        color: #2a2550 !important;

        font-size: 13px !important;
        font-weight: 800 !important;
    }

    .at-input-wrap {
        position: relative !important;
    }

    .at-input-icon {
        position: absolute !important;
        left: 16px !important;
        top: 50% !important;

        width: 19px !important;
        height: 19px !important;

        transform: translateY(-50%) !important;

        color: #4B3ACF !important;

        pointer-events: none !important;
        z-index: 3 !important;
        opacity: 0.8 !important;
    }

    .at-input {
        width: 100% !important;
        height: 52px !important;

        padding: 0 16px 0 46px !important;

        border: 1.5px solid #e2dfff !important;
        border-radius: 14px !important;

        outline: none !important;

        background: #fbfbfe !important;
        color: #1a1540 !important;

        font-size: 14px !important;
        font-weight: 500 !important;

        box-shadow: inset 0 2px 4px rgba(75, 58, 207, 0.02) !important;

        transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1) !important;
    }

    .at-input::placeholder {
        color: #9ca3af !important;
        font-weight: 400 !important;
    }

    .at-input:focus {
        border-color: #4B3ACF !important;
        background: #ffffff !important;

        /* Premium Glow Effect on Focus */
        box-shadow:
            0 0 0 4px rgba(75, 58, 207, 0.12),
            0 4px 15px rgba(75, 58, 207, 0.05) !important;
    }

    /* =========================================================
       BUTTONS
       ========================================================= */

    .at-login-button {
        width: 100% !important;
        height: 52px !important;

        margin-top: 6px !important;

        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px !important;

        border: 0 !important;
        border-radius: 14px !important;

        cursor: pointer !important;

        color: #ffffff !important;

        /* Deep Indigo Premium Gradient */
        background: linear-gradient(135deg, #6c5ce7 0%, #4B3ACF 50%, #3424a6 100%) !important;

        font-size: 14.5px !important;
        font-weight: 800 !important;
        letter-spacing: 0.5px !important;

        box-shadow: 0 10px 25px rgba(75, 58, 207, 0.25) !important;

        transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1) !important;
    }

    .at-login-button:hover {
        transform: translateY(-3px) scale(1.01) !important;
        
        background: linear-gradient(135deg, #7b6cf0 0%, #5645e0 50%, #4B3ACF 100%) !important;

        box-shadow: 0 15px 35px rgba(75, 58, 207, 0.35) !important;
    }

    .at-login-button:active {
        transform: translateY(0) scale(0.98) !important;
    }

    .at-register-button {
        width: 100% !important;
        height: 52px !important;

        margin-top: 12px !important;

        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px !important;

        border: 0 !important;
        border-radius: 14px !important;

        color: #ffffff !important;

        background: linear-gradient(135deg, #6c5ce7 0%, #4B3ACF 50%, #3424a6 100%) !important;

        font-size: 14.5px !important;
        font-weight: 800 !important;
        letter-spacing: 0.5px !important;

        text-decoration: none !important;

        box-shadow: 0 10px 25px rgba(75, 58, 207, 0.25) !important;

        transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1) !important;
    }

    .at-register-button:hover {
        transform: translateY(-3px) scale(1.01) !important;
        color: #ffffff !important;

        background: linear-gradient(135deg, #7b6cf0 0%, #5645e0 50%, #4B3ACF 100%) !important;

        box-shadow: 0 15px 35px rgba(75, 58, 207, 0.35) !important;
    }

    .at-button-icon {
        width: 18px !important;
        height: 18px !important;

        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;

        flex: 0 0 18px !important;
    }

    .at-button-icon svg {
        width: 18px !important;
        height: 18px !important;
        color: #ffffff !important;
    }

    /* =========================================================
       GOOGLE
       ========================================================= */

    .at-divider {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;

        margin: 22px 0 16px !important;

        color: #9ca3af !important;

        font-size: 12px !important;
        font-weight: 700 !important;
    }

    .at-divider::before,
    .at-divider::after {
        content: "" !important;
        height: 1.5px !important;
        flex: 1 !important;
        background: #e2dfff !important;
    }

    .at-google-button {
        width: 100% !important;
        height: 52px !important;

        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px !important;

        border: 1.5px solid #e5e7eb !important;
        border-radius: 14px !important;

        background: #ffffff !important;
        color: #374151 !important;

        text-decoration: none !important;

        font-size: 14px !important;
        font-weight: 700 !important;

        transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1) !important;
    }

    .at-google-button:hover {
        border-color: #4B3ACF !important;
        background: #f7f6ff !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 8px 20px rgba(75, 58, 207, 0.08) !important;
    }

    .at-google-icon {
        width: 20px !important;
        height: 20px !important;
        flex: 0 0 20px !important;
    }

    /* =========================================================
       FORGOT PASSWORD
       ========================================================= */

    .at-bottom-links {
        margin-top: 24px !important;

        text-align: center !important;

        font-size: 13px !important;
        color: #6b7280 !important;

        line-height: 1.8 !important;
    }

    .at-bottom-links a {
        color: #4B3ACF !important;
        font-weight: 900 !important;
        text-decoration: none !important;
        transition: color 0.2s ease !important;
    }

    .at-bottom-links a:hover {
        color: #3424a6 !important;
        text-decoration: underline !important;
    }

    /* =========================================================
       MOBILE & RESPONSIVE
       ========================================================= */

    @media (max-width: 820px) {

        .at-login-page {
            padding: 25px 14px 40px !important;
        }

        .at-login-shell {
            grid-template-columns: 1fr !important;
            max-width: 520px !important;
            min-height: auto !important;
            border-radius: 24px !important;
        }

        .at-login-brand {
            min-height: 285px !important;
            padding: 40px 30px !important;
        }

        .at-brand-title {
            font-size: 38px !important;
        }

        .at-brand-text {
            margin: 14px 0 22px !important;
        }

        .at-feature-list {
            grid-template-columns: 1fr 1fr !important;
        }

        .at-feature {
            padding: 12px !important;
        }

        .at-feature small {
            display: none !important;
        }

        .at-login-card {
            padding: 38px 28px 42px !important;
        }
    }

    @media (max-width: 460px) {

        .at-login-brand {
            min-height: 260px !important;
        }

        .at-brand-title {
            font-size: 32px !important;
        }

        .at-brand-text {
            font-size: 13.5px !important;
        }

        .at-feature-list {
            grid-template-columns: 1fr !important;
        }

        .at-feature small {
            display: block !important;
        }

        .at-login-card {
            padding: 32px 22px 38px !important;
        }

        .at-login-heading h1 {
            font-size: 28px !important;
        }
    }
</style>

<div class="at-login-page">

    <div class="at-login-shell">

        {{-- LEFT BRAND SECTION --}}

        <section class="at-login-brand">

            <div class="at-brand-content">

                <div class="at-badge">

                    <span class="at-badge-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             xmlns="http://www.w3.org/2000/svg">

                            <path
                                d="M12 21c4.2-2.2 7-5.8 7-10.2C19 7 16.7 4 13.5 4c-.6 0-1.1.1-1.5.3C11.6 4.1 11.1 4 10.5 4 7.3 4 5 7 5 10.8 5 15.2 7.8 18.8 12 21Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"/>

                            <path
                                d="M12 4c.1-1.5 1-2.5 2.5-3"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"/>

                        </svg>
                    </span>

                    AstrixBD

                </div>

                <h2 class="at-brand-title">
                    Welcome<br>
                    <span>Back!</span>
                </h2>

                <p class="at-brand-text">
                    Login to your account and continue enjoying
                    a fast, secure and smoothly premium top-up experience.
                </p>

                <div class="at-feature-list">

                    <div class="at-feature">

                        <div class="at-feature-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="m5 12 4.5 4.5L19 7"
                                    stroke="currentColor"
                                    stroke-width="2.4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div>
                            <strong>Fast & Secure</strong>
                            <small>Your account stays protected.</small>
                        </div>

                    </div>

                    <div class="at-feature">

                        <div class="at-feature-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.2 2 5 13h6l-.9 9L19 10h-6l.2-8Z"
                                    stroke="currentColor"
                                    stroke-width="1.9"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div>
                            <strong>Quick Access</strong>
                            <small>Manage everything from one place.</small>
                        </div>

                    </div>

                    <div class="at-feature">

                        <div class="at-feature-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="8.5"
                                    stroke="currentColor"
                                    stroke-width="1.8"/>
                                <path
                                    d="M12 8.5v3.8l2.5 1.7"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div>
                            <strong>24/7 Support</strong>
                            <small>Help is always close when needed.</small>
                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- RIGHT LOGIN SECTION --}}

        <section class="at-login-card">

            <div class="at-login-heading">

                <span class="mini">
                    AstrixBD
                </span>

                <h1>
                    {{ __('Login') }}
                </h1>

                <p>
                    Sign in to continue to your account.
                </p>

            </div>

            @error('email')
                <div class="at-error">
                    {{ $message }}
                </div>
            @enderror

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="at-field">

                    <label for="at-email">
                        {{ __('Email') }}
                    </label>

                    <div class="at-input-wrap">

                        <svg
                            class="at-input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            xmlns="http://www.w3.org/2000/svg">

                            <path
                                d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/>

                            <path d="m4 7 8 6 8-6"/>

                        </svg>

                        <input
                            id="at-email"
                            type="text"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            autocomplete="email"
                            class="at-input">

                    </div>

                </div>

                <div class="at-field">

                    <label for="at-password">
                        {{ __('Password') }}
                    </label>

                    <div class="at-input-wrap">

                        <svg
                            class="at-input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            xmlns="http://www.w3.org/2000/svg">

                            <rect
                                x="3"
                                y="10"
                                width="18"
                                height="11"
                                rx="2"/>

                            <path
                                d="M7 10V7a5 5 0 0 1 10 0v3"/>

                        </svg>

                        <input
                            id="at-password"
                            autocomplete="current-password"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            class="at-input">

                    </div>

                </div>

                <button
                    type="submit"
                    name="signin"
                    class="at-login-button">

                    <span class="at-button-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            xmlns="http://www.w3.org/2000/svg">

                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                            <path d="m10 17 5-5-5-5"/>
                            <path d="M15 12H3"/>

                        </svg>

                    </span>

                    {{ __('Login') }}

                </button>

            </form>

            <a
                href="{{ url('/register') }}"
                class="at-register-button">

                <span class="at-button-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        xmlns="http://www.w3.org/2000/svg">

                        <circle cx="9" cy="8" r="4"/>
                        <path d="M3 21c.7-4 2.7-6 6-6s5.3 2 6 6"/>
                        <path d="M19 8v6"/>
                        <path d="M16 11h6"/>

                    </svg>

                </span>

                {{ __('Register Now') }}

            </a>

            @if (
                !empty($settings->google_client_id) &&
                !empty($settings->google_client_secret)
            )

                <div class="at-divider">
                    <span>{{ __('OR') }}</span>
                </div>

                <a
                    href="{{ route('login.google') }}"
                    class="at-google-button">

                    <svg
                        class="at-google-icon"
                        viewBox="0 0 18 18"
                        xmlns="http://www.w3.org/2000/svg">

                        <path
                            d="M17.64 9.2c0-.74-.06-1.28-.19-1.84H9v3.34h4.96c-.1.83-.64 2.08-1.84 2.92l2.84 2.2c1.7-1.57 2.68-3.88 2.68-6.62z"
                            fill="#4285F4"/>

                        <path
                            d="M9 18c2.43 0 4.47-.8 5.96-2.18l-2.84-2.2c-.76.53-1.78.9-3.12.9-2.38 0-4.4-1.57-5.12-3.74L.97 13.04C2.45 15.98 5.48 18 9 18z"
                            fill="#34A853"/>

                        <path
                            d="M3.88 10.78A5.54 5.54 0 0 1 3.58 9c0-.62.11-1.22.29-1.78L.96 4.96A9.008 9.008 0 0 0 0 9c0 1.45.35 2.82.96 4.04l2.92-2.26z"
                            fill="#FBBC05"/>

                        <path
                            d="M9 3.48c1.69 0 2.83.73 3.48 1.34l2.54-2.48C13.46.89 11.43 0 9 0 5.48 0 2.44 2.02.96 4.96l2.91 2.26C4.6 5.05 6.62 3.48 9 3.48z"
                            fill="#EA4335"/>

                    </svg>

                    {{ __('Continue with Google') }}

                </a>

            @endif

            <div class="at-bottom-links">

                <div>
                    <a href="{{ route('password.request') }}">
                        {{ __('Forgot Password?') }}
                    </a>
                </div>

            </div>

        </section>

    </div>

</div>

@endsection