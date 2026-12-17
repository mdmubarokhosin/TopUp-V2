@extends('layouts.app')

@section('title')
    {{ __('Sign Up') }} {{ __('-') }} {{ $settings->site_title }}
@endsection

@section('content')

<style>
    /* =====================================================
       PAY BAZAR - REGISTER PAGE
       PURPLE THEME
       ===================================================== */

    .at-register-page,
    .at-register-page * {
        box-sizing: border-box;
    }

    .at-register-page {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 45px 18px 60px;
        position: relative;
        overflow: hidden;

        background:
            radial-gradient(
                circle at 10% 10%,
                rgba(75, 56, 208, .12),
                transparent 30%
            ),
            radial-gradient(
                circle at 90% 90%,
                rgba(75, 56, 208, .10),
                transparent 30%
            ),
            linear-gradient(
                135deg,
                #f4f2ff 0%,
                #ffffff 50%,
                #efedff 100%
            );
    }

    .at-register-page::before {
        content: "";
        position: absolute;
        width: 330px;
        height: 330px;
        top: -180px;
        left: -130px;
        border-radius: 50%;
        border: 50px solid rgba(75, 56, 208, .06);
        pointer-events: none;
    }

    .at-register-page::after {
        content: "";
        position: absolute;
        width: 400px;
        height: 400px;
        right: -210px;
        bottom: -220px;
        border-radius: 50%;
        border: 60px solid rgba(75, 56, 208, .055);
        pointer-events: none;
    }

    /* =====================================================
       MAIN SHELL
       ===================================================== */

    .at-register-shell {
        width: 100%;
        max-width: 1050px;
        min-height: 650px;

        display: grid;
        grid-template-columns: 1fr 1fr;

        position: relative;
        z-index: 2;

        overflow: hidden;

        border: 1px solid rgba(75, 56, 208, .18);
        border-radius: 28px;

        background: rgba(255, 255, 255, .97);

        box-shadow:
            0 25px 70px rgba(27, 18, 92, .13),
            0 5px 20px rgba(75, 56, 208, .08);

        backdrop-filter: blur(12px);
    }

    /* =====================================================
       LEFT BRAND
       ===================================================== */

    .at-register-brand {
        position: relative;

        padding: 55px 48px;

        display: flex;
        align-items: center;

        color: #ffffff;

        overflow: hidden;

        background:
            radial-gradient(
                circle at 80% 20%,
                rgba(138, 120, 255, .25),
                transparent 28%
            ),
            linear-gradient(
                145deg,
                #1b125c 0%,
                #3625a1 48%,
                #4b38d0 100%
            );
    }

    .at-register-brand::before {
        content: "";

        position: absolute;
        width: 300px;
        height: 300px;
        right: -135px;
        top: -125px;
        border-radius: 50%;
        border: 45px solid rgba(255, 255, 255, .07);
    }

    .at-register-brand::after {
        content: "";

        position: absolute;
        width: 230px;
        height: 230px;
        left: -120px;
        bottom: -130px;
        border-radius: 50%;
        border: 35px solid rgba(255, 255, 255, .055);
    }

    .at-register-brand-content {
        position: relative;
        z-index: 2;
        width: 100%;
    }

    /* =====================================================
       BADGE
       ===================================================== */

    .at-register-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        width: fit-content;

        padding: 7px 13px;
        margin-bottom: 22px;

        border: 1px solid rgba(255, 255, 255, .24);
        border-radius: 999px;

        background: rgba(255, 255, 255, .09);

        font-size: 12px;
        font-weight: 800;

        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .at-register-badge-icon {
        width: 16px;
        height: 16px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .at-register-badge-icon svg {
        width: 16px;
        height: 16px;
        display: block;
    }

    /* =====================================================
       TITLE
       ===================================================== */

    .at-register-title {
        margin: 0;

        font-size: clamp(35px, 4vw, 52px);

        line-height: 1.02;

        font-weight: 900;

        letter-spacing: -1.5px;
    }

    .at-register-title span {
        color: #b6aaff;
    }

    .at-register-text {
        max-width: 420px;

        margin: 18px 0 28px;

        color: rgba(255, 255, 255, .84);

        font-size: 14px;

        line-height: 1.7;
    }

    /* =====================================================
       FEATURES
       ===================================================== */

    .at-register-features {
        display: grid;
        gap: 12px;

        max-width: 420px;
    }

    .at-register-feature {
        display: flex;
        align-items: center;

        gap: 12px;

        padding: 12px 14px;

        border-radius: 14px;

        border: 1px solid rgba(255, 255, 255, .12);

        background: rgba(255, 255, 255, .07);

        transition: .2s ease;
    }

    .at-register-feature:hover {
        transform: translateX(4px);
        background: rgba(255, 255, 255, .11);
    }

    .at-register-feature-icon {
        width: 35px;
        height: 35px;

        flex: 0 0 35px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 10px;

        color: #3625a1;

        background: #b6aaff;
    }

    .at-register-feature-icon svg {
        width: 18px;
        height: 18px;
        display: block;
    }

    .at-register-feature strong {
        display: block;
        font-size: 13px;
    }

    .at-register-feature small {
        display: block;

        margin-top: 2px;

        color: rgba(255, 255, 255, .68);

        font-size: 11px;
    }

    /* =====================================================
       REGISTER CARD
       ===================================================== */

    .at-register-card {
        padding: 42px clamp(25px, 5vw, 60px);

        display: flex;
        flex-direction: column;
        justify-content: center;

        background: #ffffff;
    }

    .at-register-heading {
        margin-bottom: 22px;
    }

    .at-register-heading .mini {
        display: inline-block;

        margin-bottom: 8px;

        color: #4b38d0;

        font-size: 11px;

        font-weight: 800;

        letter-spacing: 1.2px;

        text-transform: uppercase;
    }

    .at-register-heading h1 {
        margin: 0;

        color: #100a38;

        font-size: 32px;

        line-height: 1.15;

        font-weight: 900;

        letter-spacing: -.8px;
    }

    .at-register-heading p {
        margin: 8px 0 0;

        color: #6b6687;

        font-size: 13px;
    }

    /* =====================================================
       GOOGLE
       ===================================================== */

    .at-google-register {
        width: 100%;

        height: 47px;

        display: flex;

        align-items: center;
        justify-content: center;

        gap: 10px;

        border: 1px solid #ddddf0;

        border-radius: 13px;

        background: #ffffff;

        color: #16123d;

        text-decoration: none !important;

        font-size: 13px;

        font-weight: 750;

        transition: .18s ease;

        box-shadow:
            0 4px 12px rgba(27, 18, 92, .04);
    }

    .at-google-register:hover {
        border-color: #8172f0;

        background: #f4f2ff;

        transform: translateY(-1px);

        box-shadow:
            0 8px 18px rgba(27, 18, 92, .08);
    }

    .at-google-register svg {
        width: 19px;
        height: 19px;
    }

    /* =====================================================
       DIVIDER
       ===================================================== */

    .at-register-divider {
        display: flex;

        align-items: center;

        gap: 10px;

        margin: 17px 0 13px;

        color: #8d8a9e;

        font-size: 11px;

        font-weight: 700;
    }

    .at-register-divider::before,
    .at-register-divider::after {
        content: "";

        height: 1px;

        flex: 1;

        background: #e5e3f2;
    }

    /* =====================================================
       FORM FIELD
       ===================================================== */

    .at-register-field {
        margin-bottom: 11px;
    }

    .at-register-field label {
        display: block;

        margin-bottom: 6px;

        color: #16123d;

        font-size: 12px;

        font-weight: 800;
    }

    .at-register-input-wrap {
        position: relative;
    }

    .at-register-input-icon {
        position: absolute;

        left: 14px;
        top: 50%;

        width: 17px;
        height: 17px;

        transform: translateY(-50%);

        color: #4b38d0;

        pointer-events: none;
        z-index: 2;
    }

    .at-register-input {
        width: 100% !important;

        height: 45px !important;

        padding: 0 14px 0 42px !important;

        border: 1px solid #ddddf0 !important;

        border-radius: 12px !important;

        outline: none !important;

        background: #f9f8ff !important;

        color: #110d30 !important;

        font-size: 13px !important;

        box-shadow:
            inset 0 1px 2px rgba(27, 18, 92, .02) !important;

        transition: .2s ease;
    }

    .at-register-input::placeholder {
        color: #9a97af;
    }

    .at-register-input:focus {
        border-color: #4b38d0 !important;

        background: #ffffff !important;

        box-shadow:
            0 0 0 4px rgba(75, 56, 208, .11) !important;
    }

    /* =====================================================
       ERROR
       ===================================================== */

    .at-register-error {
        margin-top: 4px;
        margin-bottom: 5px;

        color: #dc2626;

        font-size: 11px;

        font-weight: 600;
    }

    /* =====================================================
       BUTTON ICON
       ===================================================== */

    .at-button-icon {
        width: 18px;
        height: 18px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        flex: 0 0 18px;
    }

    .at-button-icon svg {
        width: 18px;
        height: 18px;
        display: block;
    }

    /* =====================================================
       REGISTER BUTTON
       ===================================================== */

    .at-register-button {
        width: 100%;

        height: 49px;

        margin-top: 7px;

        display: flex;
        align-items: center;
        justify-content: center;

        gap: 9px;

        border: 0 !important;

        border-radius: 13px !important;

        cursor: pointer;

        color: #ffffff !important;

        background:
            linear-gradient(
                135deg,
                #604de3,
                #4b38d0
            ) !important;

        font-size: 14px !important;

        font-weight: 800 !important;

        text-decoration: none !important;

        box-shadow:
            0 10px 22px rgba(75, 56, 208, .20) !important;

        transition:
            transform .18s ease,
            box-shadow .18s ease,
            filter .18s ease;
    }

    .at-register-button:hover {
        transform: translateY(-1px);

        filter: brightness(1.03);

        color: #ffffff !important;

        box-shadow:
            0 13px 27px rgba(75, 56, 208, .28) !important;
    }

    /* =====================================================
       LOGIN BUTTON
       ===================================================== */

    .at-login-button {
        width: 100%;

        height: 49px;

        margin-top: 10px;

        display: flex;

        align-items: center;
        justify-content: center;

        gap: 9px;

        border: 0 !important;

        border-radius: 13px !important;

        color: #ffffff !important;

        background:
            linear-gradient(
                135deg,
                #4b38d0,
                #2c1e8a
            ) !important;

        font-size: 14px !important;

        font-weight: 800 !important;

        text-decoration: none !important;

        box-shadow:
            0 10px 22px rgba(50, 35, 150, .18);

        transition: .18s ease;
    }

    .at-login-button:hover {
        transform: translateY(-1px);

        color: #ffffff !important;

        background:
            linear-gradient(
                135deg,
                #604de3,
                #4b38d0
            ) !important;

        box-shadow:
            0 13px 27px rgba(75, 56, 208, .27);

        filter: brightness(1.03);
    }

    /* =====================================================
       FORGOT PASSWORD
       ===================================================== */

    .at-forgot-link {
        margin-top: 9px;

        text-align: right;
    }

    .at-forgot-link a {
        color: #4b38d0 !important;

        font-size: 11px;

        font-weight: 800;

        text-decoration: none !important;
    }

    .at-forgot-link a:hover {
        text-decoration: underline !important;
    }

    /* =====================================================
       MOBILE
       ===================================================== */

    @media (max-width: 820px) {

        .at-register-page {
            padding: 25px 14px 40px;
        }

        .at-register-shell {
            grid-template-columns: 1fr;

            max-width: 520px;

            min-height: auto;

            border-radius: 22px;
        }

        .at-register-brand {
            min-height: 275px;

            padding: 34px 28px;
        }

        .at-register-title {
            font-size: 36px;
        }

        .at-register-text {
            margin: 12px 0 18px;
        }

        .at-register-features {
            grid-template-columns: 1fr 1fr;
        }

        .at-register-feature {
            padding: 9px;
        }

        .at-register-feature small {
            display: none;
        }

        .at-register-card {
            padding: 34px 25px 38px;
        }
    }

    @media (max-width: 460px) {

        .at-register-brand {
            min-height: 250px;
        }

        .at-register-title {
            font-size: 31px;
        }

        .at-register-text {
            font-size: 13px;
        }

        .at-register-features {
            grid-template-columns: 1fr;
        }

        .at-register-feature small {
            display: block;
        }

        .at-register-card {
            padding: 30px 20px 34px;
        }

        .at-register-heading h1 {
            font-size: 28px;
        }
    }
</style>

<div class="at-register-page">

    <div class="at-register-shell">

        {{-- =================================================
             LEFT BRAND SECTION
             ================================================= --}}

        <section class="at-register-brand">

            <div class="at-register-brand-content">

                <div class="at-register-badge">

                    <span
                        class="at-register-badge-icon"
                        aria-hidden="true"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M12 21c4.2-2.2 7-5.8 7-10.2C19 7 16.7 4 13.5 4c-.6 0-1.1.1-1.5.3C11.6 4.1 11.1 4 10.5 4 7.3 4 5 7 5 10.8 5 15.2 7.8 18.8 12 21Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M12 4c.1-1.5 1-2.5 2.5-3"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>

                    {{ $settings->site_title }}

                </div>

                <h2 class="at-register-title">
                    Join<br>
                    <span>Us Today!</span>
                </h2>

                <p class="at-register-text">
                    Create your account and enjoy a fast,
                    secure and smooth top-up experience.
                </p>

                <div class="at-register-features">

                    {{-- EASY REGISTRATION --}}

                    <div class="at-register-feature">

                        <div
                            class="at-register-feature-icon"
                            aria-hidden="true"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="m5 12 4.5 4.5L19 7"
                                    stroke="currentColor"
                                    stroke-width="2.4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong>
                                Easy Registration
                            </strong>

                            <small>
                                Create your account in seconds.
                            </small>
                        </div>

                    </div>

                    {{-- FAST EXPERIENCE --}}

                    <div class="at-register-feature">

                        <div
                            class="at-register-feature-icon"
                            aria-hidden="true"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M13.2 2 5 13h6l-.9 9L19 10h-6l.2-8Z"
                                    stroke="currentColor"
                                    stroke-width="1.9"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong>
                                Fast Experience
                            </strong>

                            <small>
                                Quick and smooth account access.
                            </small>
                        </div>

                    </div>

                    {{-- SECURE ACCOUNT --}}

                    <div class="at-register-feature">

                        <div
                            class="at-register-feature-icon"
                            aria-hidden="true"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <rect
                                    x="4"
                                    y="10"
                                    width="16"
                                    height="11"
                                    rx="2"
                                    stroke="currentColor"
                                    stroke-width="1.9"
                                />

                                <path
                                    d="M8 10V7a4 4 0 0 1 8 0v3"
                                    stroke="currentColor"
                                    stroke-width="1.9"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong>
                                Secure Account
                            </strong>

                            <small>
                                Your account stays protected.
                            </small>
                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =================================================
             RIGHT REGISTER SECTION
             ================================================= --}}

        <section class="at-register-card">

            <div class="at-register-heading">

                <span class="mini">
                    Create Account
                </span>

                <h1>
                    {{ __('Register') }}
                </h1>

                <p>
                    Create your account to get started.
                </p>

            </div>


            {{-- =================================================
                 GOOGLE LOGIN
                 ================================================= --}}

            @if (
                !empty($settings->google_client_id) &&
                !empty($settings->google_client_secret)
            )

                <a
                    href="{{ route('login.google') }}"
                    class="at-google-register"
                    aria-label="{{ __('Login with Google') }}"
                >

                    <svg
                        viewBox="0 0 18 18"
                        xmlns="http://www.w3.org/2000/svg"
                    >

                        <path
                            d="M17.64 9.2c0-.74-.06-1.28-.19-1.84H9v3.34h4.96c-.1.83-.64 2.08-1.84 2.92l2.84 2.2c1.7-1.57 2.68-3.88 2.68-6.62z"
                            fill="#4285F4"
                        />

                        <path
                            d="M9 18c2.43 0 4.47-.8 5.96-2.18l-2.84-2.2c-.76.53-1.78.9-3.12.9-2.38 0-4.4-1.57-5.12-3.74L.97 13.04C2.45 15.98 5.48 18 9 18z"
                            fill="#34A853"
                        />

                        <path
                            d="M3.88 10.78A5.54 5.54 0 0 1 3.58 9c0-.62.11-1.22.29-1.78L.96 4.96A9.008 9.008 0 0 0 0 9c0 1.45.35 2.82.96 4.04l2.92-2.26z"
                            fill="#FBBC05"
                        />

                        <path
                            d="M9 3.48c1.69 0 2.83.73 3.48 1.34l2.54-2.48C13.46.89 11.43 0 9 0 5.48 0 2.44 2.02.96 4.96l2.91 2.26C4.6 5.05 6.62 3.48 9 3.48z"
                            fill="#EA4335"
                        />

                    </svg>

                    {{ __('Login with Google') }}

                </a>

                <div class="at-register-divider">
                    <span>
                        {{ __('OR') }}
                    </span>
                </div>

            @endif


            {{-- =================================================
                 REGISTER FORM
                 ================================================= --}}

            <form
                method="POST"
                action="{{ route('register') }}"
            >

                @csrf


                {{-- FULL NAME --}}

                <div class="at-register-field">

                    <label for="register-name">
                        {{ __('Full Name') }}
                    </label>

                    <div class="at-register-input-wrap">

                        <svg
                            class="at-register-input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <circle
                                cx="12"
                                cy="8"
                                r="4"
                            />

                            <path
                                d="M4 21c.7-4 3.3-6 8-6s7.3 2 8 6"
                            />
                        </svg>

                        <input
                            id="register-name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            class="at-register-input"
                            required
                        >

                    </div>

                    @error('name')
                        <div class="at-register-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- PHONE --}}

                <div class="at-register-field">

                    <label for="register-phone">
                        {{ __('Phone') }}
                    </label>

                    <div class="at-register-input-wrap">

                        <svg
                            class="at-register-input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <rect
                                x="6"
                                y="2"
                                width="12"
                                height="20"
                                rx="2"
                            />

                            <path d="M10 18h4" />
                        </svg>

                        <input
                            id="register-phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Enter your phone number"
                            autocomplete="tel"
                            class="at-register-input"
                            required
                        >

                    </div>

                    @error('phone')
                        <div class="at-register-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- EMAIL --}}

                <div class="at-register-field">

                    <label for="register-email">
                        {{ __('Email') }}
                    </label>

                    <div class="at-register-input-wrap">

                        <svg
                            class="at-register-input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"
                            />

                            <path d="m4 7 8 6 8-6" />
                        </svg>

                        <input
                            id="register-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            autocomplete="email"
                            class="at-register-input"
                            required
                        >

                    </div>

                    @error('email')
                        <div class="at-register-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- PASSWORD --}}

                <div class="at-register-field">

                    <label for="register-password">
                        {{ __('Password') }}
                    </label>

                    <div class="at-register-input-wrap">

                        <svg
                            class="at-register-input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <rect
                                x="3"
                                y="10"
                                width="18"
                                height="11"
                                rx="2"
                            />

                            <path
                                d="M7 10V7a5 5 0 0 1 10 0v3"
                            />
                        </svg>

                        <input
                            id="register-password"
                            type="password"
                            name="password"
                            placeholder="Create a password"
                            autocomplete="new-password"
                            class="at-register-input"
                            required
                        >

                    </div>

                    @error('password')
                        <div class="at-register-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- CONFIRM PASSWORD --}}

                <div class="at-register-field">

                    <label for="register-password-confirmation">
{{ __('Confirm Password') }}
                    </label>

                    <div class="at-register-input-wrap">

                        <svg
                            class="at-register-input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                d="M20 6 9 17l-5-5"
                            />
                        </svg>

                        <input
                            id="register-password-confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            class="at-register-input"
                            required
                        >

                    </div>

                </div>


                {{-- TERMS --}}

                <input
                    type="hidden"
                    name="terms"
                    value="1"
                >


                {{-- REGISTER BUTTON --}}

                <button
                    type="submit"
                    name="signup"
                    class="at-register-button"
                >

                    <span
                        class="at-button-icon"
                        aria-hidden="true"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <circle
                                cx="9"
                                cy="8"
                                r="4"
                            />

                            <path
                                d="M3 21c.7-4 2.7-6 6-6s5.3 2 6 6"
                            />

                            <path d="M19 8v6" />

                            <path d="M16 11h6" />
                        </svg>
                    </span>

                    {{ __('Register') }}

                </button>

            </form>


            {{-- LOGIN BUTTON --}}

            <a
                href="{{ route('login') }}"
                class="at-login-button"
            >

                <span
                    class="at-button-icon"
                    aria-hidden="true"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"
                        />

                        <path d="m10 17 5-5-5-5" />

                        <path d="M15 12H3" />
                    </svg>
                </span>

                {{ __('Login Now') }}

            </a>


            {{-- FORGOT PASSWORD --}}

            <div class="at-forgot-link">

                <a href="{{ route('password.request') }}">
                    {{ __('Forgot Password?') }}
                </a>

            </div>

        </section>

    </div>

</div>

@endsection

@push('script')
@endpush