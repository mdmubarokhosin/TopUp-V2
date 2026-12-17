<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'variation_id',
        'amount',
        'profit',
        'delivery_message',
        'account_info',
        'provider_data',
        'track_id',
        'quantity',
        'attempts',
        'status',
    ];

    protected $casts = [
        'attempts'      => 'boolean',
        'account_info'  => 'array',
        'provider_data' => 'array',
    ];

    /**
     * 👑 গ্লোবাল অটোমেটিক ট্র্যাকিং লজিক 👑
     * যেকোনো উপায়ে অর্ডার কমপ্লিট বা ক্যানসেল হলে ইউজারের total_spent আপডেট হবে।
     */
    protected static function boot()
    {
        parent::boot();

        // ১. যখনই কোনো নতুন অর্ডার তৈরি হবে এবং সেটি যদি সরাসরি COMPLETED স্ট্যাটাসে থাকে
        static::created(function ($order) {
            if ($order->status == Status::COMPLETED) {
                $user = User::find($order->user_id);
                if ($user) {
                    $user->increment('total_spent', $order->amount);
                }
            }
        });

        // ২. যখন কোনো পুরনো অর্ডার আপডেট হবে (যেমন: pending/processing থেকে completed হবে)
        static::updated(function ($order) {
            // যদি অর্ডারের স্ট্যাটাস পরিবর্তন হয়ে Status::COMPLETED হয়
            if ($order->isDirty('status') && $order->status == Status::COMPLETED) {
                $user = User::find($order->user_id);
                if ($user) {
                    $user->increment('total_spent', $order->amount);
                }
            }
            
            // যদি অর্ডারটি আগে COMPLETED ছিল কিন্তু পরে ক্যানসেল/রিফান্ড (cancelled) করা হয়
            if ($order->isDirty('status') && $order->status == 'cancelled' && $order->getOriginal('status') == Status::COMPLETED) {
                $user = User::find($order->user_id);
                if ($user) {
                    if ($user->total_spent >= $order->amount) {
                        $user->decrement('total_spent', $order->amount);
                    } else {
                        $user->total_spent = 0;
                        $user->save();
                    }
                }
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variation(): BelongsTo
    {
        return $this->belongsTo(Variation::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function voucher(): HasOne
    {
        return $this->hasOne(Voucher::class);
    }

    public function isPending(): bool
    {
        return $this->status === Status::PENDING;
    }
}
