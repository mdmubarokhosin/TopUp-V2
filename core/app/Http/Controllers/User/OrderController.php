<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\OrderService;
use App\Constants\Status;
use App\Models\Order;
use App\Models\User;
use App\Models\AutoVoucher;

class OrderController extends Controller
{
    public function index(Request $request, OrderService $orderService)
    {
        $orders = $orderService->getMine($request->query());
        return view('user.orders', compact('orders'));
    }
    
    public function auto_verify(Request $request)
    {
        $orderId = $request->input('orderid');
        $status  = $request->input('status');
        $content = $request->input('content');

        if (!$orderId) {
            return response()->json(['message' => 'Missing order ID'], 400);
        }

        $order = Order::find($orderId);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($status === 'success') {
            // যদি অর্ডারটি আগে কমপ্লিট না হয়ে থাকে, তবেই টাকা যোগ হবে (ডাবল কাউন্ট ঠেকাতে)
            if ($order->status != Status::COMPLETED) {
                $order->status = Status::COMPLETED;
                $order->save();

                // ইউজারের total_spent অ্যাকাউন্টে অর্ডারের দাম যোগ করা
                $user = User::find($order->user_id);
                if ($user) {
                    $user->increment('total_spent', $order->amount);

                    // 👑 VIP Auto Upgrade System Added
                    $this->checkAndApplyVipStatus($user);
                }
            }

            return response()->json(['message' => 'Order marked as completed']);
        }

        $order->status = 'processing';
        $order->voucher_code = $content;
        $order->save();

        if ($content === "Invalid Player ID" || $content === "region does not match") {
            $order->status = 'cancelled';
            $order->save();
          
            $autoVoucher = AutoVoucher::where('order_id', $order->id)->first();
            if ($autoVoucher) {
                $autoVoucher->status = Status::AVAILABLE;
                $autoVoucher->save();
            }

            $user = User::find($order->user_id);
            if ($user) {
                $user->increment('balance', $order->amount);
                // অর্ডার ক্যানসেল বা রিফান্ড হলে total_spent থেকে টাকা কেটে নেওয়া
                if ($user->total_spent >= $order->amount) {
                    $user->decrement('total_spent', $order->amount);
                } else {
                    $user->total_spent = 0;
                    $user->save();
                }

                // 👑 VIP Auto Downgrade System Added (টাকা রিফান্ড হলে ভিআইপি থেকে বাদ যাবে যদি লিমিট কমে যায়)
                $this->checkAndApplyVipStatus($user);
            }
        }

        return response()->json(['message' => 'Order marked as processing']);
    }

    public function addOrder(Request $request, OrderService $orderService)
    {
        $validator = validator()->make($request->all(), [
            'variation_id' => 'required|exists:variations,id',
            'quantity' => 'sometimes|required|integer|min:1',
            'payment_method' => 'required|string'
        ]);

        if ($validator->fails()) {
            return back()->with('error', __('Variation ID and Payment Method fields are required.'));
        }

        $response = $orderService->addOrder($request);

        // অর্ডারটি যদি সাথে সাথে সফল বা কমপ্লিট হয়ে যায় (যেমন ওয়ালেট পেমেন্টে)
        // তাহলে ইউজারের total_spent আপডেট করার জন্য এই কোড
        $this->updateSpentForLatestOrder();

        return $response;
    }

    public function payNow(Request $request, OrderService $orderService)
    {
        $validator = validator()->make($request->all(), [
            'id' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->with('error', __('Order ID field is required.'));
        }

        $response = $orderService->payNow($request->id);

        // পে নাও করার পর অর্ডার কমপ্লিট হলে স্পেন্ট আপডেট হবে
        $this->updateSpentForLatestOrder();

        return $response;
    }

    /**
     * ইনস্ট্যান্ট বা সফল অর্ডারের ক্ষেত্রে total_spent আপডেট করার হেল্পার ফাংশন
     */
    private function updateSpentForLatestOrder()
    {
        if (auth()->check()) {
            $user = auth()->user();
            // ইউজারের সর্বশেষ কমপ্লিট হওয়া অর্ডারটি চেক করা
            $latestCompletedOrder = Order::where('user_id', $user->id)
                                         ->where('status', Status::COMPLETED)
                                         ->orderBy('id', 'desc')
                                         ->first();

            if ($latestCompletedOrder) {
                // আমরা ডাটাবেজে ম্যানুয়ালিও চেক করে নিতে পারি অথবা সেফটির জন্য ডিরেক্ট সাম করতে পারি
                $totalSpent = Order::where('user_id', $user->id)
                                   ->where('status', Status::COMPLETED)
                                   ->sum('amount');
                
                $user->total_spent = $totalSpent;
                $user->save();

                // 👑 VIP Auto Upgrade/Downgrade Check Added
                $this->checkAndApplyVipStatus($user);
            }
        }
    }

    /**
     * 👑 ইউজারের VIP মেম্বারশিপ স্ট্যাটাস অটোমেটিক চেক করার কোর ফাংশন
     */
    private function checkAndApplyVipStatus(User $user)
    {
        try {
            // যদি ইউজারের 'is_manual_vip' লক অন থাকে, তবে অটোমেটিক সিস্টেম হাত দেবে না
            if ($user->is_manual_vip == 1) {
                return;
            }

            // ফিলামেন্টের GeneralSettings থেকে অথবা gs() গ্লোবাল হেল্পার থেকে vip_requirement মান আনা
            $vipRequirement = 5000; // ডিফল্ট ৫০০০ টাকা ব্যাকআপ
            if (function_exists('gs') && isset(gs()->vip_requirement)) {
                $vipRequirement = (int) gs()->vip_requirement;
            }

            // ইউজারের মোট খরচ যদি টার্গেটের সমান বা বেশি হয়, তবে সে VIP হবে, নাহলে সাধারণ কাস্টমার
            if ($user->total_spent >= $vipRequirement) {
                $user->is_vip = 1;
            } else {
                $user->is_vip = 0;
            }
            
            $user->save();
        } catch (\Exception $e) {
            // কোনো এরর আসলে অ্যাপ ক্র্যাশ করা থেকে আটকাবে
        }
    }
}
