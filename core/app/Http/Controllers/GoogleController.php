<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Services\ReferralService;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function signInwithGoogle()
    {
        return Socialite::driver('google')->redirect();
    }
    public function callbackToGoogle(Request $request)
    {
        try {
            $user = Socialite::driver('google')->user();

            $findUser = User::where('email', $user->email)->first();

            if ($findUser) {
                // গুগল দিয়ে আবার লগইন করলে প্রোফাইল ছবি সবসময় আপডেট/সেভ থাকবে
                $findUser->google_profile_picture = $user->avatar;
                $findUser->save();

                Auth::login($findUser, true);
                return redirect(route('home'));
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'gauth_id' => $user->id,
                    'google_profile_picture' => $user->avatar,
                    'password' => Hash::make(strRandom())
                ]);

                if ($newUser->markEmailAsVerified()) {
                    event(new Verified($newUser));
                }

                // 🎁 রেফারেল লিংক দিয়ে এসে থাকলে বোনাস প্রসেস করা হয় (ফ্রড প্রোটেকশনসহ)
                try {
                    app(ReferralService::class)->processReferralBonus($newUser, $request);
                } catch (Throwable $e) {
                    // রেফারেল প্রসেসিং ব্যর্থ হলেও রেজিস্ট্রেশন আটকে থাকবে না
                }

                Auth::login($newUser, true);
                return redirect(route('home'));
            }
        } catch (Exception $e) {
            abort(401);
        }
    }
}
