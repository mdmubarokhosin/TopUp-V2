<?php

namespace App\Services;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    /**
     * নতুন ইউজার রেজিস্ট্রেশনের পর রেফারেল বোনাস প্রসেস করে।
     * (Normal Register + Google Register উভয় জায়গা থেকে কল হয়)
     */
    public function processReferralBonus(User $newUser, Request $request): void
    {
        // রেফারেল সিস্টেম বন্ধ থাকলে কিছুই করবে না
        if (!gs()->enable_referral_system) {
            return;
        }

        $refCode = $request->cookie('ref_code');

        if (empty($refCode)) {
            return;
        }

        $referrer = User::where('referral_code', $refCode)->first();

        // রেফারার না পাওয়া গেলে বা নিজেই নিজের লিংকে জয়েন করলে বোনাস দেওয়া হবে না
        if (!$referrer || $referrer->id === $newUser->id) {
            return;
        }

        $ip       = (string) $request->ip();
        $deviceId = (string) $request->cookie('device_id');

        $referrerBonus = (float) gs()->referrer_bonus_coin;
        $newUserBonus  = (float) gs()->new_user_bonus_coin;

        // ============================================================
        // ফ্রড প্রোটেকশন: একই ডিভাইস/আইপি থেকে আগে কোনো সফল রেফারেল
        // বোনাস নেওয়া হয়ে থাকলে, এবার আর বোনাস দেওয়া হবে না।
        // ============================================================
        $alreadyUsed = Referral::where('status', Referral::STATUS_SUCCESS)
            ->where(function ($query) use ($ip, $deviceId) {
                $query->where('ip_address', $ip);

                if (!empty($deviceId)) {
                    $query->orWhere('device_hash', $deviceId);
                }
            })
            ->exists();

        if ($alreadyUsed) {
            Referral::create([
                'referrer_id'         => $referrer->id,
                'referred_id'         => $newUser->id,
                'referrer_bonus_coin' => 0,
                'new_user_bonus_coin' => 0,
                'ip_address'          => $ip,
                'device_hash'         => $deviceId,
                'status'              => Referral::STATUS_BLOCKED,
                'remarks'             => 'Duplicate device/IP detected, bonus not credited.',
            ]);

            return;
        }

        DB::transaction(function () use ($referrer, $newUser, $ip, $deviceId, $referrerBonus, $newUserBonus) {
            $referrerLocked = User::where('id', $referrer->id)->lockForUpdate()->first();
            $referrerLocked->gold_coin += $referrerBonus;
            $referrerLocked->save();

            $newUserLocked = User::where('id', $newUser->id)->lockForUpdate()->first();
            $newUserLocked->gold_coin += $newUserBonus;
            $newUserLocked->referred_by = $referrer->id;
            $newUserLocked->save();

            Referral::create([
                'referrer_id'         => $referrer->id,
                'referred_id'         => $newUser->id,
                'referrer_bonus_coin' => $referrerBonus,
                'new_user_bonus_coin' => $newUserBonus,
                'ip_address'          => $ip,
                'device_hash'         => $deviceId,
                'status'              => Referral::STATUS_SUCCESS,
                'remarks'             => 'Referral bonus credited.',
            ]);
        }, 5);
    }
}
