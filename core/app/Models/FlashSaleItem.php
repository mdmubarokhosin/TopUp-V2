<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class FlashSaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'discount_price',
        'offer_price',
        'ends_at',
        'is_active',
        'order_column',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'ends_at' => 'datetime',
        'discount_price' => 'decimal:2',
        'offer_price' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * শুধু Enabled এবং মেয়াদ শেষ হয়নি এমন আইটেম গুলো।
     * ends_at খালি রাখা হলে সেটাকে "কখনো শেষ হবে না" ধরা হবে।
     */
    public function scopeActiveOnly(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('ends_at')
                  ->orWhere('ends_at', '>', now());
            });
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->ends_at !== null && $this->ends_at->isPast();
    }
}
