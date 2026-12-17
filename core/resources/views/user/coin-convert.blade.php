@extends('layouts.app')

@section('title')
    {{ __('Convert Coin') }} {{ __('-') }} {{ $settings->site_title }}
@endsection

@section('content')
{{-- Google Hind Siliguri Font --}}
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
{{-- Font Awesome Icons --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<section class="coin-convert">
  <div class="mx-auto container text-center m-4">
    <div class="px-4 md:px-0" style="max-width: 700px; margin: auto;">

      {{-- STATS CARDS (Updated Design matching Image) --}}
      <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm my-4 text-left" style="font-family: 'Hind Siliguri', sans-serif;">
        
        {{-- Balance Card --}}
        <div class="bg-[#f8fafc] rounded-2xl p-4 flex items-center gap-4 mb-4">
          {{-- হালকা হলুদ চারকোনা ব্যাকগ্রাউন্ড এবং গোল্ডেন আইকন --}}
          <div class="w-14 h-14 rounded-lg bg-[#fef9c3] flex items-center justify-center shrink-0 border border-yellow-200">
            <i class="fas fa-circle text-2xl" style="color: #FFD700;"></i>
          </div>
          <div>
            <p class="text-xs font-semibold tracking-wider text-slate-500 uppercase mb-1">
              {{ __('Your Gold Coin') }}
            </p>
            <h2 class="text-2xl font-bold text-slate-900">
              {{ amount($user->gold_coin, 0) }} <span class="text-base font-semibold text-slate-500">{{ __('Coins') }}</span>
            </h2>
          </div>
        </div>

        {{-- Details List --}}
        <div class="space-y-3 px-1">
          <div class="flex justify-between items-center py-2 border-b border-gray-100">
            <span class="text-slate-600 font-medium text-sm md:text-base">{{ __('Conversion Rate') }}</span>
            <span class="font-bold text-slate-800 text-sm md:text-base">
              {{ amount(gs()->coin_convert_coin_amount, 0) }} {{ __('Coins') }} = {{ price(gs()->coin_convert_money_amount, 2) }}
            </span>
          </div>

          <div class="flex justify-between items-center pt-1">
            <span class="text-slate-600 font-medium text-sm md:text-base">{{ __('Minimum Convert') }}</span>
            <span class="font-bold text-slate-800 text-sm md:text-base">
              {{ amount(gs()->min_coin_to_convert, 0) }} {{ __('Coins') }}
            </span>
          </div>
        </div>

      </div>

      {{-- CONVERT FORM CARD --}}
      <div class="bg-white border rounded-lg overflow-hidden mx-auto mr-2 mt-10">
        <div class="text-left px-3 flex items-center">
          <span class="mr-2" style="font-size: 1.25rem;">
            <i class="fas fa-circle-dollar-to-slot" style="color: #FFD700;"></i>
          </span>
          <h2 class="text-lg text-black py-2 font-normal fb" style="font-family: 'Hind Siliguri', sans-serif;"> {{ __('Convert Gold Coin To Money') }}</h2>
        </div>
        <hr>
        <div class="p-3 text-left">

          @if (gs()->enable_coin_convert)
            <form action="{{ route('user.coin.convert.store') }}" method="POST">
              @csrf
              <label class="block text-sm font-bold mb-1" style="font-family: 'Hind Siliguri', sans-serif;">{{ __('Gold Coin Amount') }}</label>
              <input type="number" name="coin_amount" step="0.01" min="1"
                     placeholder="{{ __('Minimum') }} {{ amount(gs()->min_coin_to_convert, 0) }}"
                     class="w-full px-3 py-2 text-sm border rounded-lg outline-none" required>
              <p class="text-xs text-gray-600 mt-2" style="font-family: 'Hind Siliguri', sans-serif;">
                {{ __('সর্বনিম্ন :amount Gold Coin জমা হলে আপনি Money-তে কনভার্ট করতে পারবেন।', ['amount' => amount(gs()->min_coin_to_convert, 0)]) }}
              </p>
              <button type="submit"
                      class="mt-3 px-6 py-2 text-white text-sm font-semibold rounded-lg shadow-lg btn-primary gosizi-btn"
                      style="background-color: {{ $settings->theme_color }}; font-family: 'Hind Siliguri', sans-serif;">
                {{ __('Convert Now') }}
              </button>
            </form>
          @else
            <p class="text-sm text-gray-600" style="font-family: 'Hind Siliguri', sans-serif;">{{ __('বর্তমানে Coin Convert সিস্টেমটি বন্ধ আছে।') }}</p>
          @endif

        </div>
      </div>

      {{-- HISTORY CARD --}}
      <div class="bg-white border rounded-lg overflow-hidden mx-auto mr-2 mt-5 mb-10">
        <div class="text-left px-3 flex items-center">
          <svg class="mr-2" viewBox="0 0 24 24" style="width: 22px; height: 22px;">
            <path fill="currentColor" d="M11 15H17V17H11V15M9 7H7V9H9V7M11 13H17V11H11V13M11 9H17V7H11V9M9 11H7V13H9V11M21 5V19C21 20.1 20.1 21 19 21H5C3.9 21 3 20.1 3 19V5C3 3.9 3.9 3 5 3H19C20.1 3 21 3.9 21 5M19 5H5V19H19V5M9 15H7V17H9V15Z"></path>
          </svg>
          <h2 class="text-lg text-black py-2 font-normal fb" style="font-family: 'Hind Siliguri', sans-serif;"> {{ __('Conversion History') }}</h2>
        </div>
        <hr>

        @forelse ($conversions as $conversion)
          <div class="conversions-list border-b-2 m-2">
            <div class="sm:flex">
              <div class="w-full sm:w-1/2">
                <p class="px-3 py-1 text-left" style="font-family: 'Hind Siliguri', sans-serif;">
                  <span class="font-bold">{{ __('Date') }}: </span> {{ custom_date($conversion) }}
                </p>
                <p class="px-3 py-1 text-left" style="font-family: 'Hind Siliguri', sans-serif;">
                  <span class="font-bold">{{ __('Gold Coin') }}: </span> {{ amount($conversion->coin_amount, 0) }}
                </p>
              </div>
              <div class="w-full sm:w-1/2">
                <p class="px-3 py-1 text-left" style="font-family: 'Hind Siliguri', sans-serif;">
                  <span class="font-bold">{{ __('Received') }}: </span> {{ price($conversion->money_amount, 2) }}
                </p>
              </div>
            </div>
          </div>
        @empty
          <div class="box-form mx-auto w-36 py-4">
            <h4 class="fb-normal text-base" style="font-family: 'Hind Siliguri', sans-serif;">{{ __('No conversion found!') }}</h4>
          </div>
        @endforelse

        @if ($conversions->lastPage() > 1)
          <p class="p-3 text-gray-800 text-center border border-b">
            {{ $conversions->links('pagination') }}
          </p>
        @endif
      </div>

    </div>
  </div>
</section>
@endsection


