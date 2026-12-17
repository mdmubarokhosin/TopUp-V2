<?php

namespace App\Models;

use Filament\Panel;
use App\Constants\Role;
use App\Constants\Status;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'balance',
        'password',
        'gauth_id',
        'google_profile_picture',
        'is_reseller',
        'status',
        
        // 👑 VIP System এর কলামগুলো মাস অ্যাসাইনমেন্টে যোগ করা হলো
        'is_vip',
        'is_manual_vip',
        'total_spent',

        // 🎁 Referral & Earn System এর কলামগুলো
        'referral_code',
        'referred_by',
        'registration_ip',
        'gold_coin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_reseller'   => 'boolean',
        'status' => 'boolean',
        
        // 👑 VIP স্ট্যাটাস ডাটাবেজ থেকে সরাসরি বুলিয়ান (True/False) হিসেবে পাওয়ার জন্য কাস্টিং
        'is_vip' => 'boolean',
        'is_manual_vip' => 'boolean',

        // 🎁 Gold Coin ব্যালেন্স ডাটাবেজ থেকে সবসময় ডেসিমেল হিসেবে পাওয়ার জন্য কাস্টিং
        'gold_coin' => 'decimal:2',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === Role::ADMIN;
    }

    /**
     * নতুন ইউজার তৈরি হওয়ার সময় স্বয়ংক্রিয়ভাবে ইউনিক ৪ ডিজিটের Support PIN জেনারেট করা হয়
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->support_pin)) {
                $user->support_pin = self::generateUniqueSupportPin();
            }

            // 🎁 প্রত্যেক নতুন ইউজারের জন্য ইউনিক Referral Code জেনারেট করা হয়
            if (empty($user->referral_code)) {
                $user->referral_code = self::generateUniqueReferralCode();
            }

            // রেজিস্ট্রেশন করা আইপি সংরক্ষণ করে রাখা হয় (রেফারেল ফ্রড চেকের জন্য)
            if (empty($user->registration_ip) && request()) {
                $user->registration_ip = request()->ip();
            }
        });
    }

    /**
     * র‍্যান্ডম ৮ ক্যারেক্টারের ইউনিক Referral Code জেনারেট করে (ডাটাবেইজে ডুপ্লিকেট থাকবে না)
     */
    public static function generateUniqueReferralCode(): string
    {
        do {
            $code = strRandom(8);
        } while (self::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * র‍্যান্ডম ৪ ডিজিটের ইউনিক Support PIN জেনারেট করে (ডাটাবেইজে ডুপ্লিকেট থাকবে না)
     */
    public static function generateUniqueSupportPin(): string
    {
        do {
            $pin = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (self::where('support_pin', $pin)->exists());

        return $pin;
    }

    public function getRedirectRoute()
    {
        return match ($this->role) {
            Role::USER => '/',
            Role::ADMIN => '/admin'
        };
    }

    public function isAdmin()
    {
        return $this->role === Role::ADMIN;
    }

    public function isUser()
    {
        return $this->role === Role::USER;
    }

    public function isBanned()
    {
        return (int) $this->status === Status::INACTIVE;
    }

    public function isReseller()
    {
        return (int) $this->is_reseller === Status::ACTIVE;
    }

    /**
     * 👑 ইউজারটি VIP মেম্বার কি না তা চেক করার হেল্পার ফাংশন
     */
    public function isVip()
    {
        return $this->is_vip === true;
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * ইউজারের সাথে স্পিন হিস্ট্রি (Logs) এর কানেকশন
     */
    public function spinLogs(): HasMany
    {
        return $this->hasMany(SpinLog::class);
    }

    /**
     * এই ইউজার যাকে রেফার করে জয়েন করিয়েছেন তার সাথে রিলেশন (একজন রেফারার একাধিক ইউজার আনতে পারবেন)
     */
    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    /**
     * এই ইউজারকে যিনি রেফার করেছেন (রেফারার) তার সাথে রিলেশন
     */
    public function referredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * এই ইউজারের গোল্ড কয়েন টু মানি কনভার্সন হিস্ট্রি
     */
    public function coinConversions(): HasMany
    {
        return $this->hasMany(CoinConversion::class);
    }

    /**
     * এই ইউজারের নিজস্ব Referral Link
     */
    public function referralLink(): string
    {
        return route('register', ['ref' => $this->referral_code]);
    }
}