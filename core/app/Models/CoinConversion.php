<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoinConversion extends Model
{
    protected $table = 'coin_conversions';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'user_id',
        'coin_amount',
        'money_amount',
        'rate_used',
        'status',
    ];

    protected $casts = [
        'coin_amount' => 'decimal:2',
        'money_amount' => 'decimal:2',
        'rate_used' => 'decimal:4',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
