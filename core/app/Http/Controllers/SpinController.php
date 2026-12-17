<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SpinItem;
use App\Models\SpinLog;
use App\Models\Order;
use App\Models\Variation;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class SpinController extends Controller
{
    // ১. স্পিন পেজ ভিউ করা
    public function index()
    {
        $user = Auth::user();

        // 🔒 আজকে ইউজার ইতিমধ্যে স্পিন করেছে কিনা চেক করা হচ্ছে।
        // যদি করে থাকে, তাহলে পরবর্তী স্পিন টাইম (আগামীকাল) না আসা পর্যন্ত
        // এই হুইল পেজ আর দেখানো হবে না — বরং জেতা আইটেম অনুযায়ী
        // চেকআউট পেজে বা "already spun" পেজে পাঠিয়ে দেওয়া হবে।
        if ($user) {
            $todayLog = SpinLog::where('user_id', $user->id)
                ->whereDate('created_at', Carbon::today())
                ->latest()
                ->first();

            if ($todayLog) {
                // এই আইটেমটা জিতলে সরাসরি চেকআউট করা যায় কিনা এবং এখনো ক্লেইম করা হয়নি কিনা যাচাই
                [$claimableLog, ] = $this->getTodaysClaimableLog($user);

                if ($claimableLog) {
                    // ✅ ক্লেইম করার মতো (এখনো অর্ডার করা হয়নি এমন) একটা প্রোডাক্ট-জেতা স্পিন আছে
                    // -> সরাসরি চেকআউট পেজে পাঠিয়ে দেওয়া হচ্ছে, হুইল পেজ দেখানো হবে না
                    return redirect()->route('user.spin.checkout');
                }

                // জেতা আইটেমটা প্রোডাক্ট-লিংকড নয় (wallet/loss) অথবা ইতিমধ্যে ক্লেইম/অর্ডার করা হয়ে গেছে
                // -> হুইল পেজ না দেখিয়ে "আজকের স্পিন শেষ" পেজ দেখানো হবে
                $wonItem = SpinItem::find($todayLog->spin_item_id ?? null);
                $nextSpinAt = Carbon::tomorrow()->startOfDay();

                return view('user.spin-already-done', [
                    'spinLog' => $todayLog,
                    'wonItem' => $wonItem,
                    'nextSpinAt' => $nextSpinAt,
                ]);
            }
        }

        $spinItems = SpinItem::all();

        if ($spinItems->isEmpty()) {
            return "<h3>ডাটাবেজে কোনো স্পিন আইটেম পাওয়া যায়নি! দয়া করে প্রথমে check.sondip.shop/seed-spin-items রান করুন।</h3>";
        }

        return view('user.spin', compact('spinItems'));
    }

    // ২. স্পিন করার মেইন সিকিউর লজিক (AJAX API)
    public function spin(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json(['status' => false, 'message' => 'দয়া করে প্রথমে লগইন করুন।'], 401);
            }

            // ডেইলি লিমিট চেক
            $alreadySpun = SpinLog::where('user_id', $user->id)
                ->whereDate('created_at', Carbon::today())
                ->exists();

            if ($alreadySpun) {
                return response()->json([
                    'status' => false,
                    'message' => 'আপনি আজকে অলরেডি আপনার ফ্রি স্পিনটি ব্যবহার করে ফেলেছেন! আগামীকাল আবার চেষ্টা করুন।'
                ], 400);
            }

            // ডাটাবেজ থেকে সব আইটেম নেওয়া
            $items = SpinItem::all();

            if ($items->isEmpty()) {
                return response()->json(['status' => false, 'message' => 'দুঃখিত, বর্তমানে কোনো স্পিন অফার নেই।'], 400);
            }

            // উইনার নির্ধারণ করা
            $winnerItem = $this->determineWinner($items);

            // ইউজার ব্যালেন্স আপডেট করা (ডাইনামিক কলাম চেক) - শুধু wallet/money টাইপের জন্য
            if ($winnerItem->type == 'wallet' || $winnerItem->type == 'money') {
                if (isset($user->balance)) {
                    $user->balance += $winnerItem->value;
                } elseif (isset($user->wallet)) {
                    $user->wallet += $winnerItem->value;
                }
                $user->save();
            }

            // 🔥 ডাটাবেজ ফোর্স ইনসার্ট মেথড (যাতে $fillable বা কলাম ডিফল্ট ভ্যালুর ঝামেলা এড়ানো যায়)
            $log = new SpinLog();
            $log->user_id = $user->id;

            // ডাইনামিক কলাম ম্যাপিং (টেবিলের কলাম অনুযায়ী মান সেট করা)
            if (Schema::hasColumn('spin_logs', 'spin_item_id')) {
                $log->spin_item_id = $winnerItem->id;
            } elseif (Schema::hasColumn('spin_logs', 'item_id')) {
                $log->item_id = $winnerItem->id;
            }

            // আপনার ডাটাবেজের 'reward_name' কলামে সরাসরি উইনারের নাম পুশ করা হচ্ছে
            if (Schema::hasColumn('spin_logs', 'reward_name')) {
                $log->reward_name = $winnerItem->name;
            } elseif (Schema::hasColumn('spin_logs', 'reward')) {
                $log->reward = $winnerItem->name;
            } else {
                // সেফটি মেকানিজম: যদি কলামের নাম অন্য কিছুও হয়
                $log->reward_name = $winnerItem->name;
            }

            // নতুন যোগ হওয়া ক্লেইম-ট্র্যাকিং কলাম, যদি SQL রান করা থাকে তবেই সেট হবে
            if (Schema::hasColumn('spin_logs', 'is_claimed')) {
                $log->is_claimed = 0;
            }

            // ডাটাবেজে সেভ করা
            $log->save();

            // এই আইটেমটা জিতলে ইউজার সরাসরি চেকআউট করতে পারবে কিনা তা যাচাই করা
            $checkoutAvailable = Schema::hasColumn('spin_items', 'product_id')
                && Schema::hasColumn('spin_items', 'variation_id')
                && $winnerItem->type === 'diamond'
                && !empty($winnerItem->product_id)
                && !empty($winnerItem->variation_id);

            // সফল রেসপন্স
            return response()->json([
                'status' => true,
                'winner_id' => $winnerItem->id,
                'reward_name' => $winnerItem->name,
                'reward_type' => $winnerItem->type,
                'checkout_available' => $checkoutAvailable,
                'checkout_url' => $checkoutAvailable ? route('user.spin.checkout') : null,
                'message' => ($winnerItem->type === 'loss' || str_contains(strtolower($winnerItem->name), 'better luck'))
                    ? 'Better Luck Next Time!'
                    : "অভিনন্দন! আপনি জিতেছেন: {$winnerItem->name}"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'কোডিং বা ডাটাবেজ সমস্যা: ' . $e->getMessage()
            ], 500);
        }
    }

    // ৩. জেতা আইটেমের চেকআউট পেজ (variation অটো-লক সিলেক্টেড অবস্থায় দেখানো হয়)
    public function checkout()
    {
        $user = Auth::user();

        [$spinLog, $error] = $this->getTodaysClaimableLog($user);

        if ($error) {
            return redirect()->route('spin.index')->with('error', $error);
        }

        $spinItem = SpinItem::find($spinLog->spin_item_id ?? null);
        $variation = Variation::with('product')->find($spinItem->variation_id ?? null);

        if (!$variation || !$variation->product) {
            return redirect()->route('spin.index')->with('error', 'দুঃখিত! এই পুরষ্কারের প্রোডাক্টটি এখন আর পাওয়া যাচ্ছে না। সাপোর্টে যোগাযোগ করুন।');
        }

        $product = $variation->product;

        return view('user.spin-checkout', compact('spinLog', 'spinItem', 'variation', 'product'));
    }

    // ৪. চেকআউট কনফার্ম করে অর্ডার তৈরি করা (variation সবসময় সার্ভার সাইড থেকে লক করা, ইউজার ইনপুট থেকে না)
    public function confirmOrder(Request $request, OrderService $orderService)
    {
        $user = Auth::user();

        [$spinLog, $error] = $this->getTodaysClaimableLog($user);

        if ($error) {
            return back()->with('error', $error);
        }

        $spinItem = SpinItem::find($spinLog->spin_item_id ?? null);

        if (!$spinItem || $spinItem->type !== 'diamond' || empty($spinItem->product_id) || empty($spinItem->variation_id)) {
            return back()->with('error', 'এই পুরষ্কারটি অর্ডার করার জন্য সেটআপ করা নেই। সাপোর্টে যোগাযোগ করুন।');
        }

        $validator = validator()->make($request->all(), [
            'payment_method' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'দয়া করে পেমেন্ট মেথড সিলেক্ট করুন।');
        }

        // 🔒 সিকিউরিটি লক: ইউজারের রিকোয়েস্টে যাই থাকুক না কেন, variation সবসময়
        // স্পিনে জেতা আইটেমের ভ্যারিয়েশন থেকেই ফোর্স করা হচ্ছে, quantity সবসময় ১।
        $request->merge([
            'variation_id' => $spinItem->variation_id,
            'quantity' => 1,
        ]);

        $lastOrderIdBefore = (int) (Order::where('user_id', $user->id)->max('id') ?? 0);

        $response = $orderService->addOrder($request);

        // ঠিক এখন যে নতুন অর্ডারটা তৈরি হলো সেটা খুঁজে বের করে স্পিন লগের সাথে লিংক করা হচ্ছে,
        // যাতে এই একই স্পিন-উইন দিয়ে দ্বিতীয়বার অর্ডার করা না যায়।
        $newOrder = Order::where('user_id', $user->id)
            ->where('variation_id', $spinItem->variation_id)
            ->where('id', '>', $lastOrderIdBefore)
            ->orderByDesc('id')
            ->first();

        if ($newOrder && Schema::hasColumn('spin_logs', 'is_claimed')) {
            $spinLog->is_claimed = 1;
            if (Schema::hasColumn('spin_logs', 'order_id')) {
                $spinLog->order_id = $newOrder->id;
            }
            if (Schema::hasColumn('spin_logs', 'claimed_at')) {
                $spinLog->claimed_at = now();
            }
            $spinLog->save();
        }

        return $response;
    }

    /**
     * আজকের এমন স্পিন-লগটি বের করা যেটা ডায়মন্ড টাইপ, প্রোডাক্টের সাথে লিংকড়,
     * এবং এখনো ক্লেইম/অর্ডার করা হয়নি।
     * @return array{0: ?SpinLog, 1: ?string}
     */
    private function getTodaysClaimableLog($user): array
    {
        if (!Schema::hasColumn('spin_logs', 'is_claimed') || !Schema::hasColumn('spin_items', 'variation_id')) {
            return [null, 'দুঃখিত! এই ফিচারটি এখনো সম্পূর্ণভাবে সেটআপ করা হয়নি। দয়া করে ডাটাবেজ আপডেট (SQL) রান করুন।'];
        }

        $query = SpinLog::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->where('is_claimed', 0)
            ->latest();

        $spinLog = $query->first();

        if (!$spinLog) {
            return [null, 'দুঃখিত! আজকে আপনার ক্লেইম করার মতো কোনো স্পিন পুরষ্কার পাওয়া যায়নি, অথবা সেটি ইতিমধ্যে অর্ডার করা হয়ে গেছে।'];
        }

        $spinItem = SpinItem::find($spinLog->spin_item_id);

        if (!$spinItem || $spinItem->type !== 'diamond' || empty($spinItem->product_id) || empty($spinItem->variation_id)) {
            return [null, 'আজকের জেতা পুরষ্কারটি সরাসরি অর্ডার করার মতো নয়।'];
        }

        // 🔒 variation/product সত্যিই এখনো ডাটাবেজে আছে কিনা যাচাই করা হচ্ছে,
        // যাতে প্রোডাক্ট ডিলিট হয়ে গেলে index() <-> checkout() এর মধ্যে
        // অসীম রিডাইরেক্ট লুপ তৈরি না হয়।
        $variation = Variation::with('product')->find($spinItem->variation_id);

        if (!$variation || !$variation->product) {
            return [null, 'দুঃখিত! এই পুরষ্কারের প্রোডাক্টটি এখন আর পাওয়া যাচ্ছে না। সাপোর্টে যোগাযোগ করুন।'];
        }

        return [$spinLog, null];
    }

    // প্রাবাবিলিটি ক্যালকুলেশন
    private function determineWinner($items)
    {
        $totalWeight = $items->sum('probability');

        if ($totalWeight <= 0) {
            return $items->first();
        }

        $randomNumber = rand(1, $totalWeight);
        $currentWeight = 0;

        foreach ($items as $item) {
            $currentWeight += $item->probability;
            if ($randomNumber <= $currentWeight) {
                return $item;
            }
        }

        return $items->first();
    }
}
