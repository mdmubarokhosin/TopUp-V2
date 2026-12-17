<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use App\Models\User;

class ReferralController extends Controller
{
    public function index()
    {
        $user = User::find(user_id());

        // পুরোনো ইউজার যাদের এখনো রেফারেল কোড জেনারেট হয়নি, তাদের জন্য একবার জেনারেট করে দেওয়া হচ্ছে
        if (empty($user->referral_code)) {
            $user->referral_code = User::generateUniqueReferralCode();
            $user->save();
        }

        $referralLink = route('register', ['ref' => $user->referral_code]);

        $totalJoined = Referral::where('referrer_id', $user->id)
            ->where('status', Referral::STATUS_SUCCESS)
            ->count();

        $totalEarnedCoin = Referral::where('referrer_id', $user->id)
            ->where('status', Referral::STATUS_SUCCESS)
            ->sum('referrer_bonus_coin');

        $data = [
            'user'            => $user,
            'referralLink'    => $referralLink,
            'totalJoined'     => $totalJoined,
            'totalEarnedCoin' => $totalEarnedCoin,
        ];

        return view('user.referral', $data);
    }
}
