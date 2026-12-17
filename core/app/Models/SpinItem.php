<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpinItem extends Model
{
    protected $table = 'spin_items';

    protected $fillable = [
        'name',
        'type',
        'value',
        'probability',
        'bg_color',
        'status',
        'product_id',
        'variation_id',
    ];

    /**
     * স্পিন লগের সাথে রিলেশন (এই আইটেমটি কতবার জিতেছে)
     */
    public function spinLogs(): HasMany
    {
        return $this->hasMany(SpinLog::class, 'spin_item_id');
    }

    /**
     * এই স্পিন আইটেমটি যে প্রোডাক্টের সাথে লিংকড, সেটার রিলেশন
     * (শুধুমাত্র 'diamond' টাইপ আইটেমের জন্য প্রযোজ্য, যেটা জিতলে ইউজার চেকআউট করতে পারবে)
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * এই স্পিন আইটেমটি যে ভ্যারিয়েশনের সাথে লিংকড, সেটার রিলেশন
     */
    public function variation(): BelongsTo
    {
        return $this->belongsTo(Variation::class);
    }

    public function isDiamond(): bool
    {
        return $this->type === 'diamond';
    }

    /**
     * এই আইটেমটি জিতলে ইউজার সরাসরি অর্ডার/চেকআউট করতে পারবে কিনা,
     * তা নির্ভর করে অ্যাডমিন প্যানেলে product_id ও variation_id সেট করা আছে কিনা তার উপর।
     */
    public function hasOrderableVariation(): bool
    {
        return $this->isDiamond() && ! is_null($this->product_id) && ! is_null($this->variation_id);
    }
}
