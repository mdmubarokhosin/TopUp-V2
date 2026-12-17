<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CaptureReferralCode
{
    /**
     * প্রত্যেক ভিজিটরের জন্য একটি স্থায়ী Device ID কুকি সেট করে,
     * এবং ইউআরএল-এ ?ref=CODE থাকলে সেটি কুকিতে সংরক্ষণ করে রাখে
     * (রেজিস্ট্রেশনের সময় ব্যবহারের জন্য)।
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!$request->cookie('device_id')) {
            Cookie::queue(Cookie::make('device_id', (string) Str::uuid(), 60 * 24 * 365 * 5));
        }

        $ref = $request->query('ref');

        if (!empty($ref)) {
            Cookie::queue(Cookie::make('ref_code', $ref, 60 * 24 * 30));
        }

        return $response;
    }
}
