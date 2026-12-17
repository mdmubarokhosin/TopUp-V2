<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 🏷️ Product Badge System
     * badge_text        -> ব্যাজের লেখা (আগে থেকে থাকলে স্কিপ হবে)
     * badge_bg_color    -> প্রতিটি প্রোডাক্টের নিজস্ব ব্যাজ ব্যাকগ্রাউন্ড কালার (না দিলে Settings এর গ্লোবাল কালার ব্যবহার হবে)
     * badge_enabled     -> এই প্রোডাক্টের ব্যাজ অন/অফ থাকবে কিনা
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'badge_text')) {
                $table->string('badge_text')->nullable()->after('status');
            }
            if (!Schema::hasColumn('products', 'badge_bg_color')) {
                $table->string('badge_bg_color')->nullable()->after('badge_text');
            }
            if (!Schema::hasColumn('products', 'badge_enabled')) {
                $table->boolean('badge_enabled')->default(1)->after('badge_bg_color');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'badge_enabled')) {
                $table->dropColumn('badge_enabled');
            }
            if (Schema::hasColumn('products', 'badge_bg_color')) {
                $table->dropColumn('badge_bg_color');
            }
        });
    }
};
