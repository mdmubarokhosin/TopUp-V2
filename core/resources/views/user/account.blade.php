@extends('layouts.app') 
@section('title') {{ __('My Account') }} {{ __('-') }} {{ $settings->site_title }} @endsection 

@section('content')

{{-- START: DYNAMIC RANK CALCULATION LOGIC --}}
@php
    $spent = (float) ($totalSpent ?? 0);

    // র‍্যাংকের লিস্ট, কালার, ছবি এবং স্পেসিফিক ব্যাকগ্রাউন্ড গ্রাডিয়েন্ট
    $ranks = [
        ['level' => 1, 'name' => 'Bronze',       'min' => 0,      'max' => 100,       'color' => '#CD7F32', 'bg_gradient' => 'linear-gradient(135deg, #5D4037 0%, #A1887F 100%)', 'image' => asset('images/bronze.DC7kalHB.png')],
        ['level' => 2, 'name' => 'Silver',       'min' => 101,    'max' => 1000,      'color' => '#94A3B8', 'bg_gradient' => 'linear-gradient(135deg, #475569 0%, #94A3B8 100%)', 'image' => asset('images/silver.Dn8t5M8P.png')],
        ['level' => 3, 'name' => 'Gold',         'min' => 1001,   'max' => 5000,      'color' => '#FBBF24', 'bg_gradient' => 'linear-gradient(135deg, #92400E 0%, #FBBF24 100%)', 'image' => asset('images/gold.CX6fjxoH.png')],
        ['level' => 4, 'name' => 'Platinum',     'min' => 5001,   'max' => 10000,     'color' => '#3B82F6', 'bg_gradient' => 'linear-gradient(135deg, #1E3A8A 0%, #3B82F6 100%)', 'image' => asset('images/platinum.BwwaK-wS.png')],
        ['level' => 5, 'name' => 'Diamond',      'min' => 10001,  'max' => 25000,     'color' => '#A855F7', 'bg_gradient' => 'linear-gradient(135deg, #4C1D95 0%, #A855F7 100%)', 'image' => asset('images/diamond.cdKexuXo.png')],
        ['level' => 6, 'name' => 'Heroic',       'min' => 25001,  'max' => 50000,     'color' => '#EF4444', 'bg_gradient' => 'linear-gradient(135deg, #7F1D1D 0%, #EF4444 100%)', 'image' => asset('images/heroic.DhQ6wNf4.png')],
        ['level' => 7, 'name' => 'Master',       'min' => 50001,  'max' => 100000,    'color' => '#EA580C', 'bg_gradient' => 'linear-gradient(135deg, #7C2D12 0%, #F97316 100%)', 'image' => asset('images/master.BFdMghMq.png')],
        ['level' => 8, 'name' => 'Grand Master', 'min' => 100001, 'max' => 999999999, 'color' => '#FACC15', 'bg_gradient' => 'linear-gradient(135deg, #854D0E 0%, #FDE047 100%)', 'image' => asset('images/grand_master.BWIPs8oQ.png')] 
    ];

    $currentRank = $ranks[0];
    $nextRank = null;
    $progressPercentage = 0;
    $neededAmount = 0;

    foreach ($ranks as $index => $rank) {
        if ($spent >= $rank['min'] && $spent <= $rank['max']) {
            $currentRank = $rank;
            
            if (isset($ranks[$index + 1])) {
                $nextRank = $ranks[$index + 1];
                $tierRange = $nextRank['min'] - $currentRank['min'];
                $spentInTier = $spent - $currentRank['min'];
                $progressPercentage = ($spentInTier / $tierRange) * 100;
                if($progressPercentage > 100) $progressPercentage = 100;
                
                $neededAmount = $nextRank['min'] - $spent;
            } else {
                $progressPercentage = 100;
            }
            break;
        }
    }
@endphp
{{-- END: DYNAMIC RANK CALCULATION LOGIC --}}

<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

  .profile-container { 
      background-color: #F4F7FE; 
      min-height: 100vh; 
      padding-bottom: 80px; 
      font-family: 'Plus Jakarta Sans', sans-serif;
  }
  
  .top-banner { background: linear-gradient(180deg, #EBF3FF 0%, #F4F7FE 100%); padding-top: 30px; padding-bottom: 15px; text-align: center; }
  .avatar-box { position: relative; display: inline-block; }
  .avatar-box img { width: 90px; height: 90px; border-radius: 50%; border: 4px solid #ffffff; box-shadow: 0 4px 10px rgba(0,0,0,0.08); object-fit: cover; }
  .verified-badge { background-color: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; }
  
  .member-pill { background: #ffffff; border-radius: 16px; padding: 10px 16px; display: flex; align-items: center; justify-content: flex-start; gap: 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.03); margin-top: 15px; }
  
  .wallet-card { background: #ffffff; border-radius: 24px; padding: 24px; margin-top: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); }
  .btn-add-money { background: #0052FF; color: #ffffff; width: 100%; padding: 14px; border-radius: 16px; font-weight: 700; font-size: 16px; border: none; cursor: pointer; margin-top: 20px; display: block; text-align: center; text-decoration: none; box-shadow: 0 4px 15px rgba(0, 82, 255, 0.2); transition: 0.3s; }
  .btn-add-money:hover { background: #0042D1; }

  /* Dynamic Rank Card Styles */
  .rank-container { border-radius: 24px; padding: 24px; margin-top: 20px; color: #ffffff; text-align: center; position: relative; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
  
  /* Progress Bar with Circle Handle */
  .progress-wrapper { position: relative; margin: 8px 0; height: 8px; }
  .progress-bg { background: rgba(255, 255, 255, 0.2); border-radius: 999px; height: 100%; width: 100%; position: absolute; top: 0; left: 0; }
  .progress-bar { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #FDE047 0%, #F59E0B 100%); position: absolute; top: 0; left: 0; z-index: 1; }
  .progress-handle { position: absolute; top: 50%; transform: translate(-50%, -50%); width: 14px; height: 14px; background: #ffffff; border: 3px solid #F59E0B; border-radius: 50%; z-index: 2; box-shadow: 0 0 5px rgba(0,0,0,0.2); }
  
  .premium-box { background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 16px; padding: 16px; margin-top: 20px; text-align: left; display: flex; gap: 12px; }

  /* Grid Stats */
  .grid-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 20px; }
  .stat-card-new { background: #ffffff; border-radius: 16px; padding: 16px; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
  .stat-icon { display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; }
  .stat-text { display: flex; flex-direction: column; }
  .stat-label { font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
  .stat-value { font-size: 18px; font-weight: 800; color: #0F172A; }

  /* User Info */
  .info-title-sm { font-size: 12px; font-weight: 800; color: #1D4ED8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }
  .info-title-lg { font-size: 20px; font-weight: 800; color: #0F172A; margin-bottom: 16px; }
  .info-row { background: #ffffff; border-radius: 16px; padding: 12px 16px; display: flex; align-items: center; gap: 16px; margin-bottom: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
  .info-icon-bg { background: #EFF6FF; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #3B82F6; flex-shrink: 0; }
  .info-label { font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
  .info-value { font-size: 15px; font-weight: 700; color: #0F172A; word-break: break-all; }

  /* Timeline */
  .timeline-container { background: #ffffff; border-radius: 24px; padding: 24px; margin-top: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); }
  .timeline-item { display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; position: relative; z-index: 2;}
  .timeline-item:last-child { margin-bottom: 0; }
  .timeline-left { display: flex; align-items: center; gap: 15px; }
  .rank-icon-box { width: 54px; height: 54px; border-radius: 50%; background: #F8FAFC; display: flex; align-items: center; justify-content: center; border: 2px solid #E2E8F0; z-index: 2; position: relative; padding: 5px; }
  .rank-icon-box img { width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1)); }
  .badge-unlocked { background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 700; padding: 6px 12px; border-radius: 999px; border: 1px solid #BBF7D0; }
  .badge-current { font-size: 11px; font-weight: 700; padding: 6px 12px; border-radius: 999px; }
  .badge-locked { background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 700; padding: 6px 12px; border-radius: 999px; border: 1px solid #E2E8F0; }
</style>

<div class="profile-container">
    
    {{-- Header --}}
    <div class="top-banner">
        <div class="avatar-box">
            @if($user->google_profile_picture)
                <img src="{{ $user->google_profile_picture }}" alt="{{ $name }}">
            @elseif(auth()->user()->avatar)
                <img src="{{ auth()->user()->avatar }}" alt="{{ $name }}">
            @else
                <img src="https://ui-avatars.com/api/?name={{ strtoupper(substr($nameFirstLater ?? $name, 0, 1)) }}&size=100&background={{ str_replace('#','',$settings->theme_color ?? '0052FF') }}&color=ffffff" alt="{{ $name }}">
            @endif
        </div>

        <div style="margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; text-transform: uppercase; margin: 0;">{{ $name }}</h1>
            <span class="verified-badge">
                <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>    
                VERIFIED
            </span>
        </div>
        <p style="margin: 5px 0 0; font-size: 13px; color: #64748B; font-weight: 500;">Support PIN: {{ $user->support_pin ?? 'N/A' }}</p>
    </div>

    <div style="max-width: 500px; margin: 0 auto; padding: 0 16px;">

        {{-- Dynamic Member Mini Pill --}}
        <div class="member-pill">
            <div style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: #F8FAFC; border-radius: 12px; padding: 4px;">
                <img src="{{ $currentRank['image'] }}" style="max-width: 100%; max-height: 100%; object-fit: contain;" alt="{{ $currentRank['name'] }}">
            </div>
            <div>
                <h4 style="margin: 0; font-size: 16px; font-weight: 800; color: {{ $currentRank['color'] }};">{{ $currentRank['name'] }} Member</h4>
                <p style="margin: 0; font-size: 12px; color: #64748B; font-weight: 600;">Level {{ $currentRank['level'] }} / Current Rank</p>
            </div>
        </div>

        {{-- Wallet Balance Card --}}
        <div class="wallet-card">
            <div style="color: #64748B; font-size: 13px; font-weight: 700; text-transform: uppercase;">Wallet Balance</div>
            <div style="margin-top: 8px; display: flex; align-items: baseline; gap: 6px;">
                <span style="font-size: 24px; color: #475569; font-weight: 600;">Tk</span>
                <span style="font-size: 42px; font-weight: 800; color: #0F172A; line-height: 1;">{{ number_format($balance, 0) }}</span>
            </div>
            
            <a href="{{ url('/add-funds') }}" class="btn-add-money">Add Money</a>
        </div>

        {{-- DYNAMIC RANK CONTAINER (Background changes based on rank) --}}
        <div class="rank-container" style="background: {{ $currentRank['bg_gradient'] }};">
            <div style="position: relative; z-index: 2;">
                <div style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 10px;">
                    <img src="{{ $currentRank['image'] }}" style="width: 70px; height: 70px; object-fit: contain; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));" alt="{{ $currentRank['name'] }}">
                    <span style="color: rgba(255,255,255,0.8); font-size: 13px; font-weight: 600;">Level {{ $currentRank['level'] }}</span>
                </div>
                
                <p style="margin: 0; font-size: 11px; color: rgba(255,255,255,0.7); text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">CURRENT RANK</p>
                <h2 style="margin: 4px 0 6px; font-size: 28px; font-weight: 800; color: #ffffff;">{{ $currentRank['name'] }}</h2>
                
                @if($nextRank)
                    <p style="margin: 0; font-size: 13px; color: rgba(255,255,255,0.9);">{{ $currentRank['name'] }} unlocked! Push towards {{ $nextRank['name'] }}.</p>
                    <div style="margin-top: 20px;">
                        <div style="display: flex; justify-content: space-between; font-size: 12px; color: #ffffff; font-weight: 700; margin-bottom: 6px;">
                            <span>{{ number_format($currentRank['min']) }} - {{ number_format($currentRank['max']) }} Tk</span>
                            <span>{{ number_format($progressPercentage, 0) }}%</span>
                        </div>
                        
                        {{-- Custom Progress Bar with Image-like circle handle --}}
                        <div class="progress-wrapper">
                            <div class="progress-bg"></div>
                            <div class="progress-bar" style="width: {{ $progressPercentage }}%;"></div>
                            <div class="progress-handle" style="left: {{ $progressPercentage }}%;"></div>
                        </div>

                        <p style="margin: 8px 0 0; font-size: 12px; color: rgba(255,255,255,0.8);">Need only <b style="color: #ffffff;">{{ number_format($neededAmount) }} Tk</b> to unlock <b style="color: #FDE047;">{{ $nextRank['name'] }}</b></p>
                    </div>

                    {{-- Premium Products Banner --}}
                    <div class="premium-box">
                        <svg style="flex-shrink: 0; width: 24px; height: 24px; color: #FDE047;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <div>
                            <h5 style="margin: 0; font-size: 14px; font-weight: 800; color: #ffffff;">Unlock More Premium Products</h5>
                            <p style="margin: 4px 0 0; font-size: 11px; color: rgba(255,255,255,0.8); line-height: 1.5; font-weight: 500;">Top up more to increase your Total Spend and Rank, then unlock premium products, low-rate topups, verified profile icons, and future VIP benefits.</p>
                        </div>
                    </div>
                @else
                    <p style="margin: 0; font-size: 13px; color: #FDE047; font-weight: bold;">Congratulations! You have reached the Max Level!</p>
                @endif
            </div>
        </div>

        {{-- 4 Grid Stats --}}
        <div class="grid-stats">
            <div class="stat-card-new">
                <div class="stat-icon" style="color: #2563EB;">
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                </div>
                <div class="stat-text">
                    <span class="stat-label">Orders</span>
                    <span class="stat-value">{{ $totalOrder }}</span>
                </div>
            </div>
            
            <div class="stat-card-new">
                <div class="stat-icon" style="color: #F59E0B;">
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.736 6.979C9.208 6.193 9.696 6 10 6c.304 0 .792.193 1.264.979a1 1 0 001.715-1.029C12.279 4.784 11.232 4 10 4s-2.279.784-2.979 1.95c-.285.476-.507 1-.661 1.55h-.36a1 1 0 100 2h.13c.046.683.185 1.345.412 1.95A4.954 4.954 0 008 12.55h-.5a1 1 0 100 2h.36c.154.55.376 1.074.661 1.55C9.221 17.216 10.268 18 11.5 18c1.232 0 2.279-.784 2.979-1.95a1 1 0 10-1.715-1.029C12.292 15.807 11.804 16 11.5 16c-.304 0-.792-.193-1.264-.979a3.198 3.198 0 01-.412-1.471h1.676a1 1 0 100-2h-1.806a3.196 3.196 0 010-1.1h1.806a1 1 0 100-2H9.824a3.198 3.198 0 01.412-1.471z" clip-rule="evenodd"></path></svg>
                </div>
                <div class="stat-text">
                    <span class="stat-label">Total Spend</span>
                    <span class="stat-value">{{ number_format($spent, 0) }} Tk</span>
                </div>
            </div>

            <div class="stat-card-new">
                <div class="stat-icon" style="color: #EF4444;">
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                </div>
                <div class="stat-text">
                    <span class="stat-label">Weekly Spend</span>
                    <span class="stat-value">{{ number_format($weeklySpent ?? 0, 0) }} Tk</span>
                </div>
            </div>

            <div class="stat-card-new">
                <div class="stat-icon" style="color: #10B981;">
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
                </div>
                <div class="stat-text">
                    <span class="stat-label">Rank</span>
                    <span class="stat-value">{{ $currentRank['name'] }}</span>
                </div>
            </div>
        </div>

        {{-- User Information --}}
        <div style="margin-top: 30px;">
            <div class="info-title-sm">ACCOUNT</div>
            <div class="info-title-lg">User Information</div>

            <div class="info-row">
                <div class="info-icon-bg">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <span class="info-label">NAME</span>
                    <span class="info-value">{{ $name }}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-icon-bg">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <span class="info-label">PHONE</span>
                    <span class="info-value">{{ $user->phone ?? 'Not Provided' }}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-icon-bg">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                </div>
                <div style="display: flex; flex-direction: column; overflow: hidden;">
                    <span class="info-label">EMAIL</span>
                    <span class="info-value">{{ $user->email }}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-icon-bg">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <span class="info-label">USER ID</span>
                    <span class="info-value">{{ $user->support_pin ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        {{-- YOUR PATH (Timeline) --}}
        <div class="timeline-container relative">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #0F172A;">Your Path</h3>
                <span style="color: {{ $currentRank['color'] }}; font-weight: bold;">{{ $currentRank['level'] }}/8</span>
            </div>

            <div style="position: relative;">
                {{-- Timeline Background Line --}}
                <div style="position: absolute; left: 26px; top: 10px; bottom: 30px; width: 2px; background: #E2E8F0; z-index: 1;"></div>
                
                {{-- Timeline Active Line --}}
                <div style="position: absolute; left: 26px; top: 10px; height: {{ ($currentRank['level'] - 1) * 79 }}px; width: 2px; background: {{ $currentRank['color'] }}; z-index: 1;"></div>

                @foreach($ranks as $rank)
                    <div class="timeline-item">
                        <div class="timeline-left">
                            <div class="rank-icon-box" style="{{ $spent >= $rank['min'] ? 'border-color: '.$rank['color'].'; background: #ffffff; box-shadow: 0 0 10px '.$rank['color'].'40;' : '' }}">
                                <img src="{{ $rank['image'] }}" alt="{{ $rank['name'] }}">
                            </div>
                            
                            <div>
                                <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: {{ $currentRank['name'] == $rank['name'] ? $rank['color'] : '#0F172A' }};">{{ $rank['name'] }}</h4>
                                <p style="margin: 0; font-size: 12px; color: #64748B; font-weight: 500;">{{ number_format($rank['min']) }} {{ $rank['name'] != 'Grand Master' ? '- '.number_format($rank['max']) : '+' }} Tk</p>
                            </div>
                        </div>

                        <div>
                            @if($spent > $rank['max'])
                                <span class="badge-unlocked">✓ Unlocked</span>
                            @elseif($currentRank['name'] == $rank['name'])
                                <span class="badge-current" style="background: {{ $rank['color'] }}15; color: {{ $rank['color'] }}; border: 1px solid {{ $rank['color'] }}50;">✓ Current</span>
                            @else
                                <span class="badge-locked">🔒 Locked</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection