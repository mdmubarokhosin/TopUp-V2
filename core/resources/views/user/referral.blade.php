@extends('layouts.app')

@section('title')
    {{ __('Referral & Earn') }} {{ __('-') }} {{ $settings->site_title }}
@endsection

@section('content')
{{-- Google Hind Siliguri Font --}}
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
  .exchange-btn {
    background: linear-gradient(135deg, #FFD700, #DAA520, #B8860B);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  
  .exchange-btn:hover {
    background: linear-gradient(135deg, #FFC107, #FFD700, #DAA520);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(218, 165, 32, 0.5);
  }
  
  .exchange-btn:active {
    transform: translateY(0px);
    box-shadow: 0 4px 15px rgba(218, 165, 32, 0.3);
  }
  
  /* Shine effect */
  .exchange-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
  }
  
  .exchange-btn:hover::before {
    left: 100%;
  }
  
  /* Pulse animation */
  @keyframes pulse {
    0% {
      box-shadow: 0 0 0 0 rgba(218, 165, 32, 0.7);
    }
    70% {
      box-shadow: 0 0 0 10px rgba(218, 165, 32, 0);
    }
    100% {
      box-shadow: 0 0 0 0 rgba(218, 165, 32, 0);
    }
  }
  
  .exchange-btn {
    animation: pulse 2s infinite;
  }
  
  .exchange-btn:hover {
    animation: none;
  }
  
  /* Icon rotation on hover */
  .exchange-btn .exchange-icon {
    transition: transform 0.5s ease;
  }
  
  .exchange-btn:hover .exchange-icon {
    transform: rotate(180deg);
  }
</style>

<section class="referral-earn">
  <div class="mx-auto container mx-auto text-center m-4">
    <div class="px-4 md:px-0" style="max-width: 700px; margin: auto;">

      {{-- STATS CARDS --}}
      <div class="text-center grid md:grid-cols-3 grid-cols-2 md:gap-4 gap-3 my-2 md:my-5 statics-container">
        <div class="bg-white statics">
          <h2 class="text-lg font-normal fb-normal statics-heading">{{ amount(gs()->referrer_bonus_coin, 0) }}</h2>
          <h2 class="text-lg primary-font-color-text font-normal fb-normal" style="font-family: 'Hind Siliguri', sans-serif;">{{ __('Referral Bonus Coin') }}</h2>
        </div>
        <div class="bg-white statics">
          <h2 class="text-lg font-normal fb-normal statics-heading">{{ $totalJoined }}</h2>
          <h2 class="text-lg primary-font-color-text font-normal fb-normal" style="font-family: 'Hind Siliguri', sans-serif;">{{ __('Referrals Joined') }}</h2>
        </div>
        <div class="bg-white statics col-span-2 md:col-span-1">
          <h2 class="text-lg font-normal fb-normal statics-heading">{{ amount($totalEarnedCoin, 0) }}</h2>
          <h2 class="text-lg primary-font-color-text font-normal fb-normal" style="font-family: 'Hind Siliguri', sans-serif;">{{ __('Total Earned Coin') }}</h2>
        </div>
      </div>

      {{-- REFERRAL LINK CARD --}}
      <div class="bg-white border rounded-lg overflow-hidden mx-auto mr-2 mt-10">
        <div class="text-left px-3 flex items-center">
          <span class="mr-2" style="font-size: 1.25rem;">
            <i class="fas fa-gift" style="color: #ff4757;"></i>
          </span>
          <h2 class="text-lg text-black py-2 font-normal fb" style="font-family: 'Hind Siliguri', sans-serif;"> {{ __('Your Referral Link') }}</h2>
        </div>
        <hr>
        <div class="p-3">
          <div class="flex items-center border rounded-lg overflow-hidden" style="max-width: 100%;">
            <input id="referralLinkInput" type="text" readonly value="{{ $referralLink }}"
                   class="w-full px-3 py-2 text-sm text-gray-700 bg-gray-50 border-0 outline-none" style="min-width: 0;">
            <button type="button" onclick="copyReferralLink()"
                    class="px-4 py-2 text-white text-sm font-semibold" style="background-color: {{ $settings->theme_color }}; white-space: nowrap;">
              {{ __('Copy') }}
            </button>
          </div>
          <p class="text-left text-sm text-gray-600 mt-3 px-1" style="font-family: 'Hind Siliguri', sans-serif;">
            {{ __('আপনার এই লিংক দিয়ে কেউ নতুন অ্যাকাউন্ট খুললে আপনি এবং তিনি উভয়েই Gold Coin বোনাস পাবেন।') }}
          </p>
        </div>
      </div>

      {{-- RULES CARD --}}
      <div class="bg-white border rounded-lg overflow-hidden mx-auto mr-2 mt-5">
        <div class="text-left px-3 flex items-center">
          <svg class="mr-2" viewBox="0 0 24 24" style="width: 22px; height: 22px;">
            <path fill="currentColor" d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2M18 20H6V4H13V9H18V20Z"></path>
          </svg>
          <h2 class="text-lg text-black py-2 font-normal fb" style="font-family: 'Hind Siliguri', sans-serif;"> {{ __('Rules') }}</h2>
        </div>
        <hr>
        <div class="p-3 text-left">
          <ul class="text-sm text-gray-700" style="list-style: disc; padding-left: 1.2rem; line-height: 1.9; font-family: 'Hind Siliguri', sans-serif;">
            <li>{{ __('শুধু মাত্র রেফারেল লিংক দিয়ে নতুন অ্যাকাউন্ট খুললেই বোনাস পাওয়া যাবে।') }}</li>
            <li>{{ __('একই ডিভাইস বা আইপি থেকে বারবার রেফার করে বোনাস নেওয়া যাবে না।') }}</li>
            <li>{{ __('ফেক বা ডুপ্লিকেট অ্যাকাউন্ট কোনো বোনাস পাবে না।') }}</li>
            <li>{{ __('প্রয়োজন মনে করলে এডমিন যেকোনো রেফারেল বোনাস বাতিল করতে পারবেন।') }}</li>
          </ul>
        </div>
      </div>

      <div class="mt-5 mb-10">
        <a href="{{ route('user.coin.convert') }}"
           class="exchange-btn inline-flex items-center px-6 py-2 text-white text-sm font-semibold rounded-lg shadow-lg"
           style="font-family: 'Hind Siliguri', sans-serif;">
          <svg xmlns="http://www.w3.org/2000/svg" class="exchange-icon h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
          </svg>
          {{ __('Exchange Gold Coin') }}
        </a>
      </div>

    </div>
  </div>
</section>

<script>
  function copyReferralLink() {
    const input = document.getElementById('referralLinkInput');
    input.select();
    input.setSelectionRange(0, 99999);

    navigator.clipboard.writeText(input.value).then(function () {
      if (typeof toastr !== 'undefined') {
        toastr.success("{{ __('Referral link copied!') }}");
      }
    }).catch(function () {
      document.execCommand('copy');
    });
  }
</script>
@endsection