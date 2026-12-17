<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    public const PLACEHOLDER_IMAGE_PATH = 'assets/template/images/placeholder.jpeg';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'type',
        'percentage',
        'uid_checker',
        'input',
        'status',
        'has_tutorial',
        'tutorial_link',
        'tutorial_text',
        'badge_text', // এখানে badge_text যুক্ত করা হয়েছে
        'badge_bg_color',
        'badge_enabled',
        'is_premium', // প্রিমিয়াম প্রোডাক্ট সিস্টেম
        'premium_unlock_target', // আনলক টারগেট এমাউন্ট
        'external_link', // 🔗 Product Link সিস্টেম: এই লিংকে ইউজারকে রিডাইরেক্ট করা হবে
        'link_enabled', // 🔗 এই প্রোডাক্টের লিংক অন/অফ
    ];

    protected $casts = [
        'status' => 'boolean',
        'has_tutorial' => 'boolean',
        'uid_checker' => 'integer',
        'is_premium' => 'boolean',
        'premium_unlock_target' => 'decimal:2',
        'badge_enabled' => 'boolean',
        'link_enabled' => 'boolean',
    ];

    protected $appends = [
        'image_url',
    ];

    public function variations(): HasMany
    {
        return $this->hasMany(Variation::class);
    }
    
    public function shell(): BelongsTo
    {
        return $this->belongsTo(Shell::class);
    }
    
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->hasMedia()
        ? $this->getFirstMediaUrl()
        : self::PLACEHOLDER_IMAGE_PATH;
    }

    public function isVoucher(): bool
    {
        return $this->type === Status::VOUCHER;
    }

    public function isInGame(): bool
    {
        return $this->type === Status::INGAME;
    }

    public function isTopup(): bool
    {
        return $this->type === Status::TOPUP;
    }
    
    public function isSubscription(): bool
    {
        return $this->type === Status::SUBSCRIPTION;
    }

    /**
     * 👑 Premium Product System
     * ইউজারের total_spent, প্রোডাক্টের premium_unlock_target এর সমান বা বেশি হলে true রিটার্ন করবে।
     */
    public function isPremiumUnlockedFor(?User $user): bool
    {
        if (!$this->is_premium) {
            return true;
        }

        if (!$user) {
            return false;
        }

        return (float) $user->total_spent >= (float) $this->premium_unlock_target;
    }

    /**
     * 🔗 Product Link সিস্টেম
     * এই প্রোডাক্টের জন্য কোনো এক্সটার্নাল লিংক এনাবল করা আছে কিনা এবং লিংক সেট করা আছে কিনা চেক করে।
     * true হলে ইউজার সাইট থেকে ক্লিক করলে external_link এ নিয়ে যাবে, নাহলে normal topup/checkout পেজে যাবে।
     */
    public function hasActiveLink(): bool
    {
        return (bool) $this->link_enabled && !empty($this->external_link);
    }
}
