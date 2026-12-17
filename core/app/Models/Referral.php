<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    protected $table = 'referrals';

    // রেফারেল স্ট্যাটাস কনস্ট্যান্ট
    public const STATUS_SUCCESS   = 'success';
    public const STATUS_BLOCKED   = 'blocked';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'referrer_id',
        'referred_id',
        'referrer_bonus_coin',
        'new_user_bonus_coin',
        'ip_address',
        'device_hash',
        'status',
        'remarks',
    ];

    protected $casts = [
        'referrer_bonus_coin' => 'decimal:2',
        'new_user_bonus_coin' => 'decimal:2',
    ];

    /**
     * যিনি রেফার করেছেন (রেফারার)
     */
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    /**
     * যিনি রেফারেল লিংক দিয়ে জয়েন করেছেন (নতুন ইউজার)
     */
    public function referred(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_id');
    }

    public function isSuccess(): bool
    {
        return $this->status === self::STATUS_SUCCESS;
    }
}
