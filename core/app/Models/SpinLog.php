<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpinLog extends Model
{
    protected $fillable = [
        'user_id',
        'spin_item_id',
        'reward_name',
        'is_claimed',
        'order_id',
        'claimed_at',
    ];

    protected $casts = [
        'is_claimed' => 'boolean',
        'claimed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function spinItem(): BelongsTo
    {
        return $this->belongsTo(SpinItem::class, 'spin_item_id');
    }

    /**
     * এই স্পিন-জয়ের বিপরীতে যে অর্ডারটি তৈরি হয়েছে (একবার ক্লেইম করার পর)
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
