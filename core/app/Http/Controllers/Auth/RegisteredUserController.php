<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use App\Providers\RouteServiceProvider;
use App\Services\ReferralService;
use Throwable; // সকল ধরণের এরর বা এক্সেপশন ধরার জন্য যোগ করা হয়েছে

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // ইউজার বড় হাতের ইমেইল লিখলেও সেটিকে স্বয়ংক্রিয়ভাবে ছোট হাতের অক্ষরে রূপান্তর করা হলো
        if ($request->has('email')) {
            $request->merge([
                'email' => strtolower($request->email)
            ]);
        }

        $request->validate([
            'name' => ['required', 'string', 'min:5', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:11', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['required', 'accepted']
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        // 🎁 রেফারেল লিংক দিয়ে এসে থাকলে বোনাস প্রসেস করা হয় (ফ্রড প্রোটেকশনসহ)
        try {
            app(ReferralService::class)->processReferralBonus($user, $request);
        } catch (Throwable $e) {
            // রেফারেল প্রসেসিং ব্যর্থ হলেও রেজিস্ট্রেশন আটকে থাকবে না
        }

        // মেইল পাঠানোর সময় যেকোনো ধরনের ভুল বা ত্রুটি (RfcComplianceException সহ) এড়াতে ট্রাই-ক্যাচ ব্লক
        try {
            if(!empty(gs()->smtp_host)){
                event(new Registered($user));
            }
        } catch (Throwable $e) {
            // মেইল সার্ভার বা ইমেইল ফরম্যাটে ভুল থাকলেও রেজিস্ট্রেশন আটকে থাকবে না, সাইলেন্টলি ইগনোর হবে
        }

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
