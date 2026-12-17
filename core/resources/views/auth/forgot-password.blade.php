@extends('layouts.app')

@section('title')
    {{ __('Reset Password') }} {{ __('-') }} {{ $settings->site_title }}
@endsection

@section('content')

<style>
    /* =====================================================
       AP TOPUP - RESET PASSWORD
       #4B38D0 THEME
       ===================================================== */

    .at-reset-page,
    .at-reset-page * {
        box-sizing: border-box;
    }

    .at-reset-page {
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
                #f5f6ff 0%,
                #ffffff 50%,
                #f0f2ff 100%
            );
    }

    .at-reset-page::before {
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

    .at-reset-page::after {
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

    .at-reset-shell {
        width: 100%;
        max-width: 1050px;
        min-height: 650px;

        display: grid;
        grid-template-columns: 1fr 1fr;

        position: relative;
        z-index: 2;

        overflow: hidden;

        border: 1px solid rgba(75, 56, 208, .15);
        border-radius: 28px;

        background: rgba(255, 255, 255, .97);

        box-shadow:
            0 25px 70px rgba(20, 15, 50, .08),
            0 5px 20px rgba(75, 56, 208, .10);

        backdrop-filter: blur(12px);
    }

    /* =====================================================
       LEFT BRAND
       ===================================================== */

    .at-reset-brand {
        position: relative;

        padding: 55px 48px;

        display: flex;
        align-items: center;

        color: #ffffff;

        overflow: hidden;

        background:
            radial-gradient(
                circle at 80% 20%,
                rgba(135, 120, 250, .35),
                transparent 28%
            ),
            linear-gradient(
                145deg,
                #2b1f7d 0%,
                #4B38D0 48%,
                #6c5ce7 100%
            );
    }

    .at-reset-brand::before {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        right: -135px;
        top: -125px;
        border-radius: 50%;
        border: 45px solid rgba(255, 255, 255, .07);
    }

    .at-reset-brand::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        left: -120px;
        bottom: -130px;
        border-radius: 50%;
        border: 35px solid rgba(255, 255, 255, .055);
    }

    .at-reset-brand-content {
        position: relative;
        z-index: 2;
        width: 100%;
    }

    /* =====================================================
       BADGE
       ===================================================== */

    .at-reset-badge {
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

    .at-reset-badge-icon {
        width: 16px;
        height: 16px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .at-reset-badge-icon svg {
        width: 16px;
        height: 16px;
        display: block;
    }

    /* =====================================================
       TITLE
       ===================================================== */

    .at-reset-title {
        margin: 0;

        font-size: clamp(35px, 4vw, 52px);

        line-height: 1.02;

        font-weight: 900;

        letter-spacing: -1.5px;
    }

    .at-reset-title span {
        color: #d8d4ff;
    }

    .at-reset-text {
        max-width: 420px;

        margin: 18px 0 28px;

        color: rgba(255, 255, 255, .84);

        font-size: 14px;

        line-height: 1.7;
    }

    /* =====================================================
       FEATURES
       ===================================================== */

    .at-reset-features {
        display: grid;
        gap: 12px;

        max-width: 420px;
    }

    .at-reset-feature {
        display: flex;
        align-items: center;

        gap: 12px;

        padding: 12px 14px;

        border-radius: 14px;

        border: 1px solid rgba(255, 255, 255, .12);

        background: rgba(255, 255, 255, .07);

        transition: .2s ease;
    }

    .at-reset-feature:hover {
        transform: translateX(4px);
        background: rgba(255, 255, 255, .11);
    }

    .at-reset-feature-icon {
        width: 35px;
        height: 35px;

        flex: 0 0 35px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 10px;

        color: #4B38D0;

        background: #ffffff;
        
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .at-reset-feature-icon svg {
        width: 18px;
        height: 18px;
        display: block;
    }

    .at-reset-feature strong {
        display: block;
        font-size: 13px;
    }

    .at-reset-feature small {
        display: block;

        margin-top: 2px;

        color: rgba(255, 255, 255, .68);

        font-size: 11px;
    }

    /* =====================================================
       RIGHT CARD
       ===================================================== */

    .at-reset-card {
        padding: 42px clamp(25px, 5vw, 60px);

        display: flex;
        flex-direction: column;
        justify-content: center;

        background: #ffffff;
    }

    .at-reset-heading {
        margin-bottom: 24px;
    }

    .at-reset-heading .mini {
        display: inline-block;

        margin-bottom: 8px;

        color: #4B38D0;

        font-size: 11px;

        font-weight: 800;

        letter-spacing: 1.2px;

        text-transform: uppercase;
    }

    .at-reset-heading h1 {
        margin: 0;

        color: #1a1540;

        font-size: 32px;

        line-height: 1.15;

        font-weight: 900;

        letter-spacing: -.8px;
    }

    .at-reset-heading p {
        margin: 8px 0 0;

        color: #6b7280;

        font-size: 13px;

        line-height: 1.6;
    }

    /* =====================================================
       STATUS MESSAGE
       ===================================================== */

    .at-reset-status {
        margin-bottom: 16px;

        padding: 12px 14px;

        border: 1px solid #e2dfff;

        border-radius: 12px;

        background: #f3f2ff;

        color: #3424a6;

        font-size: 12px;

        font-weight: 600;
    }

    /* =====================================================
       FORM
       ===================================================== */

    .at-reset-field {
        margin-bottom: 13px;
    }

    .at-reset-field label {
        display: block;

        margin-bottom: 6px;

        color: #2a2550;

        font-size: 12px;

        font-weight: 800;
    }

    .at-reset-input-wrap {
        position: relative;
    }

    .at-reset-input-icon {
        position: absolute;

        left: 14px;
        top: 50%;

        width: 17px;
        height: 17px;

        transform: translateY(-50%);

        color: #4B38D0;

        pointer-events: none;
        z-index: 2;
    }

    .at-reset-input {
        width: 100% !important;

        height: 47px !important;

        padding: 0 14px 0 42px !important;

        border: 1px solid #e2dfff !important;

        border-radius: 12px !important;

        outline: none !important;

        background: #fbfbfe !important;

        color: #1a1540 !important;

        font-size: 13px !important;

        transition: .2s ease;
    }

    .at-reset-input::placeholder {
        color: #9ca3af;
    }

    .at-reset-input:focus {
        border-color: #4B38D0 !important;

        background: #ffffff !important;

        box-shadow:
            0 0 0 4px rgba(75, 56, 208, .12) !important;
    }

    /* =====================================================
       ERROR
       ===================================================== */

    .at-reset-error {
        display: block;

        margin-top: 5px;

        color: #dc2626;

        font-size: 11px;

        font-weight: 600;
    }

    /* =====================================================
       RESET BUTTON
       ===================================================== */

    .at-reset-button {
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
                #6c5ce7,
                #4B38D0
            ) !important;

        font-size: 14px !important;

        font-weight: 800 !important;

        box-shadow:
            0 10px 22px rgba(75, 56, 208, .25) !important;

        transition: .18s ease;
    }

    .at-reset-button:hover {
        transform: translateY(-1px);

        filter: brightness(1.03);

        box-shadow:
            0 13px 27px rgba(75, 56, 208, .35) !important;
    }

    .at-reset-button-icon {
        width: 18px;
        height: 18px;

        display: inline-flex;

        align-items: center;
        justify-content: center;
    }

    .at-reset-button-icon svg {
        width: 18px;
        height: 18px;
    }

    /* =====================================================
       LOGIN BUTTON
       ===================================================== */

    .at-reset-login-button {
        width: 100%;

        height: 49px;

        margin-top: 10px;

        display: flex;

        align-items: center;
        justify-content: center;

        gap: 9px;

        border-radius: 13px;

        color: #ffffff !important;

        background:
            linear-gradient(
                135deg,
                #4B38D0,
                #3424a6
            ) !important;

        font-size: 14px;

        font-weight: 800;

        text-decoration: none !important;

        box-shadow:
            0 10px 22px rgba(75, 56, 208, .25);

        transition: .18s ease;
    }

    .at-reset-login-button:hover {
        transform: translateY(-1px);

        color: #ffffff !important;

        background:
            linear-gradient(
                135deg,
                #6c5ce7,
                #4B38D0
            ) !important;

        box-shadow:
            0 13px 27px rgba(75, 56, 208, .35);
    }

    /* =====================================================
       MOBILE
       ===================================================== */

    @media (max-width: 820px) {

        .at-reset-page {
            padding: 25px 14px 40px;
        }

        .at-reset-shell {
            grid-template-columns: 1fr;

            max-width: 520px;

            min-height: auto;

            border-radius: 22px;
        }

        .at-reset-brand {
            min-height: 275px;

            padding: 34px 28px;
        }

        .at-reset-title {
            font-size: 36px;
        }

        .at-reset-text {
            margin: 12px 0 18px;
        }

        .at-reset-features {
            grid-template-columns: 1fr 1fr;
        }

        .at-reset-feature {
            padding: 9px;
        }

        .at-reset-feature small {
            display: none;
        }

        .at-reset-card {
            padding: 34px 25px 38px;
        }
    }

    @media (max-width: 460px) {

        .at-reset-brand {
            min-height: 250px;
        }

        .at-reset-title {
            font-size: 31px;
        }

        .at-reset-text {
            font-size: 13px;
        }

        .at-reset-features {
            grid-template-columns: 1fr;
        }

        .at-reset-feature small {
            display: block;
        }

        .at-reset-card {
            padding: 30px 20px 34px;
        }

        .at-reset-heading h1 {
            font-size: 28px;
        }
    }
</style>

<div class="at-reset-page">

    <div class="at-reset-shell">

        {{-- =================================================
             LEFT BRAND SECTION
             ================================================= --}}

        <section class="at-reset-brand">

            <div class="at-reset-brand-content">

                <div class="at-reset-badge">

                    <span class="at-reset-badge-icon" aria-hidden="true">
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

                <h2 class="at-reset-title">
                    Reset<br>
                    <span>Password!</span>
                </h2>

                <p class="at-reset-text">
                    Forgot your password? No worries.
                    Enter your email and we will help you
                    recover access to your account securely.
                </p>

                <div class="at-reset-features">

                    <div class="at-reset-feature">

                        <div class="at-reset-feature-icon">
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
                            <strong>Easy Recovery</strong>

                            <small>
                                Recover your account easily.
                            </small>
                        </div>

                    </div>

                    <div class="at-reset-feature">

                        <div class="at-reset-feature-icon">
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
                            <strong>Fast Process</strong>

                            <small>
                                Quick password recovery.
                            </small>
                        </div>

                    </div>

                    <div class="at-reset-feature">

                        <div class="at-reset-feature-icon">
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
                            <strong>Secure Recovery</strong>

                            <small>
                                Your account remains protected.
                            </small>
                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =================================================
             RIGHT RESET SECTION
             ================================================= --}}

        <section class="at-reset-card">

            <div class="at-reset-heading">

                <span class="mini">
                    Account Recovery
                </span>

                <h1>
                    {{ __('Reset Password') }}
                </h1>

                <p>
                    Enter your email to receive a password
                    reset link.
                </p>

            </div>


            {{-- STATUS MESSAGE --}}

            @if (session('status'))

                <div class="at-reset-status" role="alert">
                    {{ session('status') }}
                </div>

            @endif


            {{-- RESET FORM --}}

            <form
                method="POST"
                action="{{ route('password.email') }}"
            >

                @csrf

                <div class="at-reset-field">

                    <label for="reset-email">
                        {{ __('Email') }}
                    </label>

                    <div class="at-reset-input-wrap">

                        <svg
                            class="at-reset-input-icon"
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
                            id="reset-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            autocomplete="email"
                            class="at-reset-input"
                            required
                        >

                    </div>

                    @error('email')

                        <span class="at-reset-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- RESET BUTTON --}}

                <button
                    type="submit"
                    name="reset"
                    class="at-reset-button"
                >

                    <span class="at-reset-button-icon">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                d="M20 11a8 8 0 1 0 2 5.3"
                                stroke-linecap="round"
                            />

                            <path
                                d="M20 5v6h-6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>

                    {{ __('Reset Password') }}

                </button>

            </form>


            {{-- LOGIN BUTTON --}}

            <a
                href="{{ route('login') }}"
                class="at-reset-login-button"
            >

                <span class="at-reset-button-icon">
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

                {{ __('Remember your password? Login Now') }}

            </a>

        </section>

    </div>

</div>

@endsection