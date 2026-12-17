<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Site Title')</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ is_array($settings->seo_description) ? implode(', ', $settings->seo_description) : $settings->seo_description }}" />
    <meta name="keywords" content="{{ is_array($settings->seo_keywords) ? implode(', ', $settings->seo_keywords) : $settings->seo_keywords }}" />

    @if (!empty($settings->favicon))
        {{-- Favicon --}}
        <link rel="shortcut icon" type="image/png" href="{{ get_image($settings->favicon) }}">
    @endif

    @if ($settings->enable_pwa)
        @PWA
    @endif

    {{-- Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Site Title')">
    <meta property="og:description" content="{{ $settings->seo_description }}">
    @if (!empty($settings->fb_og_image))
        <meta property="og:image" content="{{ get_image($settings->fb_og_image) }}">
    @endif

    {{-- Twitter --}}
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Site Title')">
    <meta property="twitter:description" content="{{ $settings->seo_description }}">
    @if (!empty($settings->twitter_og_image))
        <meta property="twitter:image" content="{{ get_image($settings->twitter_og_image) }}">
    @endif

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="{{ asset('assets/template/css/bootstrap/bootstrap.min.css') }}">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="{{ asset('assets/template/fonts/fontawesome/css/all.min.css') }}">

    {{-- Toastr --}}
    <link rel="stylesheet" href="{{ asset('assets/template/js/toastr/toastr.min.css') }}">

    {{-- Custom --}}
    <link rel="stylesheet" href="{{ asset('assets/template/css/styles.css') }}?<?=rand(0000,9999)?>">

    <style>
        :root {
            --theme-color: {{ $settings->theme_color }};
            --logo-color: {{ $settings->logo_color }};
            --background-color: {{ $settings->background_color }};
            --primary-font-color: {{ $settings->font_color }};
            --navigation-background-color: {{ $settings->navigation_background_color }};
            --navigation-font-color: {{ $settings->navigation_font_color }};
            --footer-color: {{ $settings->footer_color }};
            --footer-font-color: {{ $settings->footer_font_color }};
            --content-box-color: {{ $settings->content_box_color }};
            
            @if ($settings->background_image)
                --background-image: linear-gradient(350deg, rgb(244, 249, 255), rgba(237, 244, 255, 0.79)),
                    url(data:image/png;base64,UklGRtQEAABXRUJQVlA4TMgEAAAvj8FjAAVFA4Bqa9f7P14MQ4yIiBgSsRgW316rZvat/3ZOEf135LaNJGVOc3Nplk5c8QfO8avRaXkRWzSJMwnO2STKiUVTMWJoE02L4ldsGHwygXeHpUKw1OFMGJK3gS8r5EeuWk4KaKnosum7bvrOZhcthXAYqjpaIL8GxVvYZiz66o7BwCiFkAxsgV03/LowWxj5Am15/DrU00fDYaTpjyo+n9GrATIcB7BecDyzXnCHJoaPLPqzQl8cvwrlcaKgO47Eh1gG5XEaxodgr/wzyA/BHbLyL8s/2EVUfjEL8ENwVGIID8EZ6sL4NSaoN1KxzkgcLQHJlRSWNjtQZ7pRzS7WPjtmS0gXKZ0wzQXX6PKNFPFccMErVSFIbYqhxhvVCsRtUfzIB5a7vkSTr18DSoPjcfRuIhipDAQXwsn31lFsA/WRJoIzUrlzkUJIE8E+8oBzImhjwUBpIJiDp0Xxa9MO3zREOJvgWU0Fm4aIRibB1EyC/wnmx+SmBbENnsY4Lz944nJQCA4DwRnnhfm4nzrAtFzgwdPYzwvjQHBUCCZeDb+OxDKfnTIkuTWdiimp3lrZ7pHnM8JRbq1sgVgVguO1lRXCohDM6Put6VQI7rdWVhLkOQZhwr4UflVrpAldZivtUFaBDUOZxItgrfvQIP4owyiGUY+hake9y4xISsHF8UL4HcAGG9XqPQBbvAeD/SRQTB4KSAODh5Isxi7DsQ5+lG3e3GHy5sI7eozB5DEeRo+R1sFvHR78Ovit445qHfyyDYNYit/1Dre87g73l5Ufr5/fu/6/8Ae+WQc/EMtJjc9f957PX2d8/hbTd30d/F7Yn8b37E/Ty/rTTOvg16Fa/nrS6+a3Ypjf0DS/8Uvnt3XwO9mxUm8w+RvN6G/Aj9aISg4d42MqMPobzeRvBJ3gC7qF8DsbUpW53AxXqQmS0f9TCC5IcntYdJWNZ/D/xOj/JUjXDxWyQnAlbOptK5J3SpMkfj6Dwx7MYjHU38seTxh9PI3/cWfzxrPDHweaP+yLnMvit4z7vX2B+PvCoFyI07K/VSE6/+Caa/bXUBuqTZn9N9GtojmI17K8hjXoiDn5R/I5WPNbrlbKLtU03MdOtW+2IZbZtKW243xm4yUTwbL+zTwWH4X5nkykGxH7rSNN0a7TV6NJFZkX/g2Ed/JSX2OLpsOw/O8v+80m+6wTf959FN815Oi37z86y/3yQl8HV+Lr4nf1HD+m9h4jSPy4f4LqgAQNdcg6L43dWKCgGHzX7l+VnYnxZfsZnMgjGAvVcHr+TTBcN/TPv1LtBEzs6l8HvZXc7mCxVX3lHVU13VGi8U18Hv9+cO/X/cOTet/+593nuffufe/+Y3Pv2P/cOGgzb/9z79j/3XpaRey/btNz79j/3Dg8M2//cO8wEb/9z72+fe9/+595Bh2H7n3vf/ufev3uffufex/k3rf/ufcPzL1v/3Pvv2659+1/7n1Fufen9z71j/3fjN=);
            @endif
        }

        /* FAB CSS - Fixed layout & added premium outside grey shadow */
        .fab-container {
            position: fixed;
            bottom: 95px;
            right: 15px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }
        .fab-options {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin-bottom: 5px;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
            visibility: hidden;
        }
        .fab-container.active .fab-options {
            opacity: 1;
            transform: translateY(0);
            visibility: visible;
        }
        .fab-option {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            color: white;
            text-decoration: none;
            margin-bottom: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .fab-option:hover { transform: scale(1.1); }
        .fab-whatsapp { background-color: #25D366; }
        .fab-telegram { background-color: #0088cc; }
        
        /* Down-Up Pulse Animations */
        @keyframes fabPulse {
            0% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
            100% { transform: translateY(0); }
        }
        @keyframes textPulse {
            0% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
            100% { transform: translateY(0); }
        }

        .fab-trigger-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .fab-help-text {
            background-color: #dc2626;
            color: white;
            padding: 4px 15px;
            border-radius: 2px;
            font-size: 13px;
            font-weight: 400;
            box-shadow: 0 4px 12px rgba(100, 116, 139, 0.45), 0 2px 4px rgba(0, 0, 0, 0.1); 
            transition: all 0.3s ease;
            border: none;
            animation: textPulse 2.5s ease-in-out infinite;
        }
        .fab-main-trigger {
            width: 47px;
            height: 47px;
            border-radius: 50%;
            background-color: #dc2626;
            color: white;
            border: none;
            outline: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(100, 116, 139, 0.5), 0 3px 6px rgba(0, 0, 0, 0.15); 
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            animation: fabPulse 2.5s ease-in-out infinite;
        }
        
        .fab-container.active .fab-main-trigger,
        .fab-container.active .fab-help-text {
            animation: none;
        }

        .fab-main-trigger svg {
            width: 45px;
            height: 45px;
            fill: white;
            transition: transform 0.3s ease, opacity 0.3s ease;
            position: absolute;
            background-color: #dc2626;
            border-radius: 100%;
            padding: 10px;
            border: none;
        }
        .fab-main-trigger .icon-close {
            transform: scale(0);
            opacity: 0;
        }
        .fab-container.active .fab-main-trigger {
            background-color: #dc2626;
            transform: rotate(180deg);
        }
        .fab-container.active .fab-main-trigger .icon-phone {
            transform: scale(0);
            opacity: 0;
        }
        .fab-container.active .fab-main-trigger .icon-close {
            transform: scale(1);
            opacity: 1;
            background-color: #dc2626;
        }
        .fab-container.active .fab-help-text {
            opacity: 0;
            transform: translateX(10px);
            visibility: hidden;
        }
    </style>

    <style>
        @if (!$settings->footer_menu)
            .sticky-footer-container {
                display: none;
            }

            body {
                margin-bottom: 0px;
            }
        @endif
    </style>

    @stack('style')

    {{-- extra --}}
    <link rel="stylesheet" href="{{ asset('assets/template/css/tailwindcss.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/css/custom-styles.css') }}?<?=rand(0000,9999)?>"> 

    {!! $settings->header_tags !!}
</head>

<body>
<div class="body-bg">

{{-- Navigation --}}
<div id="main-header" class="header">
  <div class="container m-auto p-2 py-3 md:py-5 md:px-0">
    <nav class="flex items-center justify-between">
      <a href="{{ route('home') }}" class="">
        <img src="{{ get_image($settings->logo) }}"  alt="{{ $settings->site_name }}" data-nuxt-img="" srcset="{{ get_image($settings->logo) }} 1x, {{ get_image($settings->logo) }} 2x" class="w-28 md:w-48 logo">
      </a>
      <div class="relative">
        <div class="flex items-center">
          <nav class="text-left hidden md:block">
            <div class="w-full flex-grow flex items-center lg:w-auto">
              <div class="text-sm flex-grow animated jackinthebox mx-auto">
                <a href="{{ route('home') }}#topup" class="block inline-block text-md font-bold mx-2 p-1 rounded-lg fb-normal link"> Topup </a>
                <a href="{{ route('home') }}/page/contact-us" class="block inline-block text-md font-bold mx-2 p-1 rounded-lg fb-normal link"> Contact Us </a>
              </div>
            </div>
          </nav>
          
          @auth
            <a href="{{ route('user.account') }}" 
               class="router-link-active router-link-exact-active flex items-center text-md px-4 py-2 shadow-md hover:shadow-2xl border rounded-full text-white font-primary" 
               aria-current="page"
               style="background-color: var(--theme-color);">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet w-4 h-4"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"></path><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"></path></svg>
                <span class="ml-1">{{ str_replace('.00', '', auth()->user()->balance) }}{{ $settings->currency_symbol ?? '৳' }}</span>
            </a>

            <div id="profileMenuToggler" class="flex items-center cursor-pointer px-2 duration-75 w-16 profile">
                @if(auth()->user()->google_profile_picture)
                    <img src="{{ auth()->user()->google_profile_picture }}" class="rounded-full" alt="{{ auth()->user()->name }}">
                @elseif(auth()->user()->avatar)
                    <img src="{{ auth()->user()->avatar }}" class="rounded-full" alt="{{ auth()->user()->name }}">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ strtoupper(substr(auth()->user()->name, 0, 1)) }}&size=96&background=f39c12&color=000000" class="rounded-full" alt="{{ auth()->user()->name }}">
                @endif
            </div>
          @else
            <div class="flex items-center justify-start">  
                <a href="{{ route('login') }}"   
                   class="router-link-active router-link-exact-active btn-pro btn-pro-login rounded border-2"   
                   style="background-color: var(--theme-color); color: #ffffff; border-color: var(--theme-color); padding: 6px 18px; font-weight: bold; display: inline-block; text-align: center; max-width: 200px; font-size: 16px; margin-left: 20px;"   
                   aria-current="page">  
                   {{ __('Login') }}  
                </a>  
            </div>
          @endauth
        </div>
        
        @auth
            <div id="userMenu" class="hidden bg-white rounded shadow-md absolute mt-12 top-0 right-0 min-w-full overflow-auto z-30">
                <nav class="flex fixed items-center justify-between h-16 bg-white text-gray-700 border-b border-gray-200 z-10 gosizi-navlist" style="position: fixed; bottom: 0px;">
                  <div class="z-10 fixed inset-0 transition-opacity">
                    <div tabindex="0" class="absolute inset-0 bg-black opacity-50 nav-overlay"></div>
                  </div>
                  <aside class="transform top-0 right-0 w-64 bg-white fixed h-full overflow-auto ease-in-out transition-all duration-300 z-30 translate-x-0" style="background-color: #ffffff !important;">
                    <button id="userButton" class="flex items-center focus:outline-none p-3">
                      @if(auth()->user()->google_profile_picture)
                          <img src="{{ auth()->user()->google_profile_picture }}" style="height: 50px; width: 50px; border-radius: 50%;" alt="{{ auth()->user()->name }}">
                      @elseif(auth()->user()->avatar)
                          <img src="{{ auth()->user()->avatar }}" style="height: 50px; width: 50px; border-radius: 50%;" alt="{{ auth()->user()->name }}">
                      @else
                          <img src="https://ui-avatars.com/api/?name={{ strtoupper(substr(auth()->user()->name, 0, 1)) }}&size=96&background=f29f2c" style="height: 50px; width: 50px; border-radius: 50%;" alt="{{ auth()->user()->name }}">
                      @endif
                      <div>
                        <div class="text-left w-full">
                          <span class="px-3 font-normal font-primary">{{ __('Hi,') }} 
                            {{ strtoupper(substr(auth()->user()->name, 0, 12)) }}<?=strlen(auth()->user()->name)>12?'...':''?></span>
                        </div>
                        <div class="text-left">
                          <span class="px-3">{{auth()->user()->email}}</span>
                        </div>
                      </div>
                    </button>
                    <div class="w-full mx-auto text-center">
                    <a href="{{ route('logout') }}" class="inline-block">
                      <button type="button" class="align-middle bg-pink-500 rounded-full mx-auto text-center hover:bg-pink-400 text-center px-1 py-2 text-white text-sm font-semibold rounded-lg inline-block shadow-lg px-6 mb-2 d-block btn-primary gosizi-btn">
                        <span class="flex items-center justify-center p-0">
                          <span class="mr-2">
                            <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="power-off" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 0.83rem;">
                              <path fill="currentColor" d="M388.5 46.3C457.9 90.3 504 167.8 504 256c0 136.8-110.8 247.7-247.5 248C120 504.3 8.2 393 8 256.4 7.9 168 54 90.3 123.5 46.3c5.8-3.7 13.5-1.8 16.9 4.2l11.8 20.9c3.1 5.5 1.4 12.5-3.9 15.9C92.8 122.9 56 185.1 56 256c0 110.5 89.5 200 200 200s200-89.5 200-200c0-70.9-36.8-133.1-92.3-168.6-5.3-3.4-7-10.4-3.9-15.9l11.8-20.9c3.3-6.1 11.1-7.9 16.9-4.3zM280 276V12c0-6.6-5.4-12-12-12h-24c-6.6 0-12 5.4-12 12v264c0 6.6 5.4 12 12 12h24c6.6 0 12-5.4 12-12z"></path>
                            </svg>
                          </span>
                          <span class="no-underline text-xs">Logout</span>
                        </span>
                      </button>
                    </a>
                    </div>
                    <hr>
                    <a href="{{ route('user.account') }}" class="text-gray-900 no-underline">
                      <span class="flex items-center p-4 font-primary">
                        <span class="mr-2">
                          <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" class="w-6 h-6">
                            <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                          </svg>
                        </span> {{ __('My Account') }} </span>
                    </a>
                    <a href="{{ route('user.orders') }}" class="text-gray-900 no-underline">
                      <span class="flex items-center p-4 font-primary">
                        <span class="mr-2">
                          <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" stroke="currentColor" viewBox="0 0 24 24" class="w-6 h-6">
                            <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                          </svg>
                        </span> {{ __('My Orders') }} </span>
                    </a>
                    <a href="{{ route('user.codes') }}" class="text-gray-900 no-underline">
                      <span class="flex items-center p-4 font-primary">
                        <span class="mr-2">
                          <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                          </svg>
                        </span>
                        <span> {{ __('My Codes') }} </span>
                      </span>
                    </a>
                    <a href="{{ route('user.transactions') }}" class="text-gray-900 no-underline">
                      <span class="flex items-center p-4 font-primary">
                        <span class="mr-2">
                          <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <line x1="8" y1="6" x2="21" y2="6"></line>
                            <line x1="8" y1="12" x2="21" y2="12"></line>
                            <line x1="8" y1="18" x2="21" y2="18"></line>
                            <line x1="3" y1="6" x2="3.01" y2="6"></line>
                            <line x1="3" y1="12" x2="3.01" y2="12"></line>
                            <line x1="3" y1="18" x2="3.01" y2="18"></line>
                          </svg>
                        </span> {{ __('My Transactions') }} </span>
                    </a>
                    <!-- 🔥 নতুন ফ্রন্ট আওয়াসাম রেফার আর্ন আইকন (ব্ল্যাক + গিফট/শেয়ার থিম) -->
                    <a href="{{ route('user.referral') }}" class="text-gray-900 no-underline">
                      <span class="flex items-center p-4 font-primary">
                        <span class="mr-2" style="font-size: 1.25rem; line-height: 1;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                                <line x1="12" y1="22.08" x2="12" y2="12"/>
                            </svg>
                        </span>
                        <span> {{ __('Referral & Earn') }} </span>
                      </span>
                    </a>
                @if ($settings->wallet)
                    <a href="{{ route('user.addfunds') }}" class="text-gray-900 no-underline">
                      <span class="flex items-center p-4 font-primary">
                        <span class="mr-2">
                          <svg class="w-6 h-6" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M3 0V3H0V5H3V8H5V5H8V3H5V0H3M10 3V5H19V7H13C11.9 7 11 7.9 11 9V15C11 16.1 11.9 17 13 17H19V19H5V10H3V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V16.72C21.59 16.37 22 15.74 22 15V9C22 8.26 21.59 7.63 21 7.28V5C21 3.9 20.1 3 19 3H10M13 9H20V15H13V9M16 10.5A1.5 1.5 0 0 0 14.5 12A1.5 1.5 0 0 0 16 13.5A1.5 1.5 0 0 0 17.5 12A1.5 1.5 0 0 0 16 10.5Z"></path>
                          </svg>
                        </span> {{ __('Add Fund') }} </span>
                    </a>
                @endif
                    <a href="{{ route('home') }}/page/contact-us" class="text-gray-900 no-underline">
                      <span class="flex items-center p-4 font-primary">
                        <span class="mr-2">
                          <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" class="w-6 h-6">
                            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                          </svg>
                        </span>
                        <span> Contact Us </span>
                      </span>
                    </a>
                    <hr>
                    <div class="w-full mx-auto text-center mt-3">
                      <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" class="align-middle bg-pink-500 rounded-full mx-auto text-center hover:bg-pink-400 text-center px-1 py-2 text-white text-sm font-semibold rounded-lg inline-block shadow-lg w-32 px-6 mb-2 d-block btn-primary gosizi-btn">
                        <span class="flex items-center justify-center">
                          <span class="mr-2">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20" width="20" xmlns="http://www.w3.org/2000/svg">
                              <path d="M12 2C6.486 2 2 6.486 2 12v4.143C2 17.167 2.897 18 4 18h1a1 1 0 0 0 1-1v-5.143a1 1 0 0 0-1-1h-.908C4.648 6.987 7.978 4 12 4s7.352 2.987 7.908 6.857H19a1 1 0 0 0-1 1V18c0 1.103-.897 2-2 2h-2v-1h-4v3h6c2.206 0 4-1.794 4-4 1.103 0 2-.833 2-1.857V12c0-5.514-4.486-10-10-10z"></path>
                            </svg>
                          </span>
                          <span class="no-underline">Support</span>
                        </span>
                      </a>
                    </div>
                  </aside>
                </nav>
            </div>
        @endauth
      </div>
    </nav>
  </div>
</div>
{{-- Navigation End --}}

@yield('content')

{{-- Footer Start --}}
<style>
    :root {
        --footer-bg: #f3f4f6;
        --footer-text: #4b5563;
        --footer-heading: #111827;
        --card-bg: #ffffff;
    }
    .nenox-footer {
        background-color: var(--footer-bg);
        padding: 50px 20px 20px; 
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: var(--footer-text);
    }
    .nenox-container {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        justify-content: space-between;
    }
    .nenox-left { flex: 1 1 300px; }
    .nenox-right { flex: 1 1 350px; max-width: 450px; }
    .n-logo { max-width: 200px; margin-bottom: 20px; display: block; }
    .n-title { font-weight: 700; font-size: 1.1rem; color: var(--footer-heading); margin: 0 0 5px; }
    .n-subtitle { font-weight: 700; font-size: 1rem; color: var(--footer-heading); margin: 0 0 15px; }
    .n-note { font-size: 0.95rem; line-height: 1.6; margin-bottom: 25px; opacity: 0.9; }
    .n-social-grid { display: none; gap: 12px; margin-bottom: 30px; }
    .n-social-btn { display: flex; align-items: center; justify-content: center; gap: 10px; background: var(--card-bg); padding: 12px; border-radius: 8px; text-decoration: none; color: var(--footer-heading); font-size: 0.9rem; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: background-color 0.2s; border: 1px solid #e5e7eb; }
    .n-social-btn:hover { background: #f9fafb; }
    .n-social-btn svg { width: 20px; height: 20px; flex-shrink: 0; }
    .nenox-right h3 { font-size: 1.4rem; font-weight: 700; color: var(--footer-heading); margin: 0 0 20px; }
    .n-contact-card { display: flex; align-items: center; background: var(--card-bg); padding: 15px 20px; border-radius: 12px; text-decoration: none; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.04); border: 1px solid #e5e7eb; transition: transform 0.2s, box-shadow 0.2s; }
    .n-contact-card:hover { transform: translateY(-3px); box-shadow: 0 4px 8px rgba(0,0,0,0.06); }
    .n-icon-wrap { width: 36px; height: 36px; margin-right: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .n-icon-wrap svg { width: 100%; height: 100%; }
    .n-card-info { display: flex; flex-direction: column; }
    .n-card-title { display: flex; align-items: center; gap: 6px; font-weight: 700; color: var(--footer-heading); font-size: 1rem; }
    .n-badge-svg { width: 20px; height: 20px; flex-shrink: 0; transform: translate(-3px, 4px); }
    .n-card-time { font-size: 0.85rem; color: #6b7280; margin-top: 3px; }
    .n-bottom { border-top: 2px solid #e5e7eb; padding-top: 25px; margin-top: 20px; text-align: center; font-size: 0.9rem; color: var(--footer-text); }
    .n-bottom a { color: #1877F2; font-weight: 700; text-decoration: none; }
    .sticky-footer-container { display: none; background: #ffffff; position: fixed; bottom: 0; left: 0; width: 100%; padding: 6px 10px 10px; box-shadow: 0 -8px 24px rgba(15, 23, 42, 0.08); z-index: 999; border: 1px solid #e2e8f0; border-bottom: none; border-radius: 24px 24px 0 0; }
    .sticky-footer-item { flex: 1; text-align: center; position: relative; }
    .sticky-footer-item a { text-decoration: none; color: #47536b; font-size: 10px; font-weight: 600; display: flex; flex-direction: column; align-items: center; gap: 2px; position: relative; opacity: 1; }
    .sticky-footer-item .menu-icon { display: flex; align-items: center; justify-content: center; width: 24px; height: 24px; font-size: 20px; line-height: 1; color: #47536b; opacity: 1; }
    .sticky-footer-item .menu-icon svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.8; opacity: 1; }
    .sticky-footer-item .menu-text { color: #47536b; font-weight: 600; letter-spacing: 0.2px; font-size: 10px; opacity: 1; }
    .sticky-footer-item.center-theme { position: relative; }
    .sticky-footer-item.center-theme a { margin-top: -34px; opacity: 1; }
    .sticky-footer-item.center-theme .menu-icon { position: relative; background-color: var(--theme-color); width: 62px; height: 62px; border-radius: 50%; border: 6px solid #ffffff; box-shadow: 0 4px 15px rgba(128, 128, 128, 0.25), 0 2px 8px rgba(128, 128, 128, 0.15); margin-bottom: 2px; color: #ffffff; font-size: 24px; display: flex; align-items: center; justify-content: center; opacity: 1; }
    .sticky-footer-item.center-theme .menu-icon svg { width: 30px; height: 30px; stroke: #ffffff; fill: none; stroke-width: 2.5; opacity: 1; }
    .sticky-footer-item.center-theme .menu-text { font-weight: 700; color: var(--theme-color); font-size: 10px; margin-top: 2px; opacity: 1; }
    .sticky-footer-item:not(.center-theme) a { margin-top: 0; }
    .sticky-footer-item:not(.center-theme) .menu-icon { background-color: transparent; width: 24px; height: 24px; border: none; box-shadow: none; color: #47536b; font-size: 20px; }
    .sticky-footer-item:not(.center-theme) .menu-icon svg { width: 22px; height: 22px; stroke: #47536b; stroke-width: 1.8; }
    .sticky-footer-item:not(.center-theme) .menu-text { color: #47536b; font-weight: 600; }

    @media (max-width: 768px) {
        .nenox-footer { padding-bottom: 65px; }
        .nenox-container { flex-direction: column; gap: 20px; }
        .nenox-right { max-width: 100%; }
        .n-social-grid { display: grid; grid-template-columns: repeat(2, 1fr); }
        .sticky-footer-container { display: flex; justify-content: space-around; align-items: flex-end; }
        body { padding-bottom: 80px; }
    }
</style>

<footer class="nenox-footer">
    <div class="nenox-container">
        <div class="nenox-left">
            <img src="{{ get_image($settings->logo) }}" alt="{{ $settings->site_name }}" data-nuxt-img="" srcset="{{ get_image($settings->logo) }} 1x, {{ get_image($settings->logo) }} 2x" class="n-logo">
            <div class="n-title">@yield('title', 'Free Fire Diamond TopUp')</div>
            <div class="n-subtitle">Largest TopUp Site In Bangladesh</div>
            <div class="n-note">
                <strong>নোটিশ:</strong> {{ $settings->notice_content ?? 'যেকোনো অর্ডার জনিত সমস্যায় মেসেঞ্জারে অর্ডারের স্ক্রিনশট এবং পেমেন্টের ট্রানজেকশন আইডি লিখে মেসেজ দিন। 18 বছরের নিচে অভিভাবকের অনুমতি ছাড়া অর্ডার করা সম্পূর্ণভাবে নিষিদ্ধ।' }}
            </div>

            <div class="n-social-grid">
                @if (!empty($settings->facebook_link))   
                <a href="{{ $settings->facebook_link }}" target="_blank" class="n-social-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="12" cy="12" r="11"/><path d="M12 23V9.5A2.5 2.5 0 0 1 15 7m-5 6h4.5"/></svg>
                    Facebook
                </a>
                @endif
                @if (!empty($settings->youtube_link))     
                <a href="{{ $settings->youtube_link }}" target="_blank" class="n-social-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 32 32" fill="#000000"><path d="M16 6c-3.766 0-7.094.39-9.125.688c-1.68.246-3.035 1.511-3.344 3.187C3.27 11.301 3 13.387 3 16s.27 4.7.531 6.125c.309 1.676 1.664 2.945 3.344 3.188c2.04.296 5.379.687 9.125.687c3.746 0 7.086-.39 9.125-.688c1.68-.242 3.035-1.511 3.344-3.187c.261-1.43.531-3.52.531-6.125s-.266-4.695-.531-6.125c-.309-1.676-1.664-2.941-3.344-3.188C23.094 6.391 19.765 6 16 6zm0 2c3.633 0 6.879.371 8.844.656A1.966 1.966 0 0 1 26.5 10.25c.242 1.32.5 3.277.5 5.75c0 2.469-.258 4.43-.5 5.75a1.957 1.957 0 0 1-1.656 1.594C22.87 23.629 19.609 24 16 24c-3.61 0-6.875-.371-8.844-.656A1.962 1.962 0 0 1 5.5 21.75C5.258 20.43 5 18.477 5 16c0-2.48.258-4.43.5-5.75a1.962 1.962 0 0 1 1.656-1.594C9.117 8.371 12.367 8 16 8zm-3 2.281V21.72l1.5-.844l7-4L23 16l-1.5-.875l-7-4zm2 3.438L18.969 16L15 18.281z"/></svg>
                    YouTube
                </a>
                @endif
                @if (!empty($settings->messenger_link))
                <a href="{{ $settings->messenger_link }}" target="_blank" class="n-social-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 256 256" fill="#000000"><path d="M236.88 26.19a9 9 0 0 0-9.16-1.57L25.06 103.93a14.22 14.22 0 0 0 2.43 27.21L80 141.45V200a15.92 15.92 0 0 0 10 14.83a15.91 15.91 0 0 0 17.51-3.73l25.32-26.26L173 220a15.88 15.88 0 0 0 10.51 4a16.3 16.3 0 0 0 5-.79a15.85 15.85 0 0 0 10.67-11.63L239.77 35a9 9 0 0 0-2.89-8.81Zm-61.14 36l-89.59 64.16l-49.6-9.73ZM96 200v-47.48l24.79 21.74Zm87.53 8l-82.68-72.5l119-85.29Z"/></svg>
                    Telegram
                </a>
                @endif
                @if (!empty($settings->whatsapp_number))
                <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" class="n-social-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 432 432" fill="#000000"><path d="M364.5 65Q427 127 427 214.5T364.5 364T214 426q-54 0-101-26L0 429l30-109Q2 271 2 214q0-87 62-149T214 3t150.5 62zM214 390q73 0 125-51.5T391 214T339 89.5T214 38T89.5 89.5T38 214q0 51 27 94l4 6l-18 65l67-17l6 3q42 25 90 25zm97-132q9 5 10 7q4 6-3 25q-3 8-15 15.5t-21 9.5q-18 2-33-2q-17-6-30-11q-8-4-15.5-8.5t-14.5-9t-13-9.5t-11.5-10t-10.5-10.5t-8.5-9.5t-7-8.5t-5.5-7t-3.5-5L128 222q-22-29-22-55q0-24 19-44q6-7 14-7q6 0 10 1q8 0 12 9q2 3 6 13l7 17.5l3 8.5q3 5 1 9q-3 7-5 9l-3 3l-3 3.5l-2 2.5q-6 6-3 11q13 22 30 37q13 11 43 26q7 3 11-1q12-15 17-21q4-6 12-3q6 3 36 17z"/></svg>
                    WhatsApp
                </a>
                @endif
            </div>
        </div>

        <div class="nenox-right">
            <h3>Contact Us</h3>

            @if (!empty($settings->whatsapp_number))
            <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" class="n-contact-card">
                <div class="n-icon-wrap">
                    <i class="fa-brands fa-whatsapp" style="color: rgb(61, 243, 96); font-size: 30px;"></i>
                </div>
                <div class="n-card-info">
                    <div class="n-card-title">
                        Whatsapp HelpLine
                        <svg class="n-badge-svg" viewBox="0 0 160 148" xmlns="http://www.w3.org/2000/svg">
                            <path d="M80 0 L96 14 L118 8 L124 30 L146 36 L140 58 L156 74 L140 90 L146 112 L124 118 L118 140 L96 134 L80 148 L64 134 L42 140 L36 118 L14 112 L20 90 L4 74 L20 58 L14 36 L36 30 L42 8 L64 14 Z" fill="#2f6fed"/>
                            <path d="M50 76 L70 96 L112 52" fill="none" stroke="#ffffff" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="n-card-time">{{ $settings->support_time ?? 'সকাল ৮টা থেকে রাত ১২টা' }}</div>
                </div>
            </a>
            @endif

            @if (!empty($settings->messenger_link))
            <a href="{{ $settings->messenger_link }}" target="_blank" class="n-contact-card">
                <div class="n-icon-wrap">
                    <i class="fa-brands fa-telegram" style="color: rgb(0, 143, 255); font-size: 30px;"></i>
                </div>
                <div class="n-card-info">
                    <div class="n-card-title">
                        Telegram HelpLine
                        <svg class="n-badge-svg" viewBox="0 0 160 148" xmlns="http://www.w3.org/2000/svg">
                            <path d="M80 0 L96 14 L118 8 L124 30 L146 36 L140 58 L156 74 L140 90 L146 112 L124 118 L118 140 L96 134 L80 148 L64 134 L42 140 L36 118 L14 112 L20 90 L4 74 L20 58 L14 36 L36 30 L42 8 L64 14 Z" fill="#2f6fed"/>
                            <path d="M50 76 L70 96 L112 52" fill="none" stroke="#ffffff" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="n-card-time">{{ $settings->support_time ?? 'সকাল ৮টা থেকে রাত ১২টা' }}</div>
                </div>
            </a>
            @endif

            @if (!empty($settings->facebook_link))
            <a href="{{ $settings->facebook_link }}" target="_blank" class="n-contact-card">
                <div class="n-icon-wrap">
                    <i class="fa-brands fa-facebook" style="color: rgb(0, 143, 255); font-size: 30px;"></i>
                </div>
                <div class="n-card-info">
                    <div class="n-card-title">
                        Facebook HelpLine
                        <svg class="n-badge-svg" viewBox="0 0 160 148" xmlns="http://www.w3.org/2000/svg">
                            <path d="M80 0 L96 14 L118 8 L124 30 L146 36 L140 58 L156 74 L140 90 L146 112 L124 118 L118 140 L96 134 L80 148 L64 134 L42 140 L36 118 L14 112 L20 90 L4 74 L20 58 L14 36 L36 30 L42 8 L64 14 Z" fill="#2f6fed"/>
                            <path d="M50 76 L70 96 L112 52" fill="none" stroke="#ffffff" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="n-card-time">{{ $settings->support_time ?? 'সকাল ৮টা থেকে রাত ১২টা' }}</div>
                </div>
            </a>
            @endif
        </div>
    </div>

    <div class="n-bottom">
        {{ __(' All Rights Reserved') }} | {{ __('Developed by') }} <a href="https://t.me/ArcbyteStudio" target="_blank" rel="noopener noreferrer">Arcbyte Studio</a>
    </div>
</footer>

{{-- ================================================ --}}
{{-- STICKY FOOTER – Conditional Center Button        --}}
{{-- ================================================ --}}
@if ($settings->footer_menu)
<div class="sticky-footer-container">
    @php $menuIndex = 0; @endphp
    @foreach ($menus as $menu)
        @php $show = false; @endphp
        @if ($menu->isBoth())
            @php $show = true; @endphp
        @endif

        @if ($menu->isUser() && auth()->check())
            @php $show = true; @endphp
        @endif

        @if ($menu->isGuest() && auth()->guest())
            @php $show = true; @endphp
        @endif

        @if ($show)
            @php $menuIndex++; @endphp
            {{-- Only add center-theme class if logged in AND it's the 3rd item --}}
            @php $isCenter = ($menuIndex == 3 && auth()->check()); @endphp
            <div class="sticky-footer-item {{ $isCenter ? 'center-theme' : '' }}">
                <a href="{{ $menu->link }}">
                    <span class="menu-icon">{!! $menu->icon !!}</span>
                    <span class="menu-text">{{ $menu->name }}</span>
                </a>
            </div>
        @endif
    @endforeach
</div>
@endif
{{-- Footer End --}}

{{-- Floating Action Menu Layer Integration --}}
<div class="fab-container">
    <div class="fab-options" id="sondipMenuLayer">
        <a href="javascript:void(0);" onclick="openSondipAi()" class="fab-option" style="background: linear-gradient(135deg, #7f58af, #64c4ed);" title="AI Chatbot">
            <i class="fas fa-robot"></i>
        </a>
        <a href="https://t.me/Code_Nexa_Dev" target="_blank" class="fab-option fab-telegram" title="Telegram">
            <i class="fab fa-telegram-plane"></i>
        </a>
        @if(!empty($settings->whatsapp_number))
        <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" class="fab-option fab-whatsapp" title="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        @endif
    </div>
    <div class="fab-trigger-wrapper">
        <div class="fab-help-text">সাহায্য লাগবে ?</div>
        <button type="button" class="fab-main-trigger" onclick="toggleSondipSupport()" aria-label="Toggle contact options">
            <svg class="icon-phone" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 0 0-1.01.24l-2.2 2.2a15.045 15.045 0 0 1-6.59-6.59l2.2-2.21a.96.96 0 0 0 .25-1A11.36 11.36 0 0 0 8.5 4c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1 0 9.39 7.61 17 17 17 .55 0 1-.45 1-1v-3.58c0-.56-.45-1.04-1-1.04z"/>
            </svg>
            <svg class="icon-close" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
            </svg>
        </button>
    </div>
</div>

</div> 

{{-- Jquery --}}
<script src="{{ asset('assets/template/js/jquery-3.7.1.min.js') }}"></script>

{{-- Bootstrap --}}
<script src="{{ asset('assets/template/js/bootstrap/bootstrap.bundle.min.js') }}"></script>

{{-- Toastr --}}
<script src="{{ asset('assets/template/js/toastr/toastr.min.js') }}"></script>

{{-- Custom JS --}}
<script>
    $(document).ready(function() {
        $('#profileMenuToggler').click(function(event) {
            event.stopPropagation();
            $('#userMenu').toggleClass('hidden');
        });

        $('.nav-overlay').click(function(event) {
            event.stopPropagation();
            $('#userMenu').addClass('hidden');
        });
        
        $(document).click(function() {
            $('#userMenu').addClass('hidden');
        });
        
        $('#userMenu').click(function(event){
            event.stopPropagation();
        });

        $('#accountButton').click(function() {
            $('.right-side-menu').toggleClass('active');
            $('#overlay').toggle();
        });

        $('#closeButton').click(function() {
            $('.right-side-menu').removeClass('active');
            $('#overlay').hide();
        });

        $('#overlay').click(function() {
            $('.right-side-menu').removeClass('active');
            $('#overlay').hide();
        });

        $(document).on('click', 'button:contains("BUY NOW"), input[type="submit"][value="BUY NOW"], .btn:contains("BUY NOW"), button:contains("Buy Now"), .btn:contains("Buy Now")', function(e) {
            var $btn = $(this);
            
            if ($btn.data('submitted') === true) {
                e.preventDefault();
                return false;
            }
            
            $btn.data('submitted', true);
            $btn.css('opacity', '0.7');
            
            var originalText = $btn.html();
            $btn.html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            
            setTimeout(function() {
                $btn.data('submitted', false);
                $btn.css('opacity', '1');
                $btn.html(originalText);
            }, 4000);
        });
    });

    function toggleSondipSupport() {
        $('.fab-container').toggleClass('active');
    }

    function openSondipAi() {
        alert("এআই চ্যাটবট সক্রিয় করতে আপনার Tidio/Crisp স্ক্রিপ্টটি যুক্ত করুন।");
    }
</script>

@include('scripts.alert')

@stack('script')

{{ $settings->footer_js }}

</body>
</html>