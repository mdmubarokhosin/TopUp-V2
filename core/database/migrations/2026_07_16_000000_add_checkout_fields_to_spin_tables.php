<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// নোট: এই মাইগ্রেশন ফাইলটি ঐচ্ছিক (optional)। আপনি যদি migration রান করতে
// না পারেন, তাহলে sql/free_spin_checkout_upgrade.sql ফাইলটি সরাসরি
// ডাটাবেজে রান করলেই যথেষ্ট। দুটোর একটা যেকোনো একটা ব্যবহার করুন, দুটোই না।
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('spin_items', 'product_id')) {
            Schema::table('spin_items', function (Blueprint $table) {
                $table->unsignedBigInteger('product_id')->nullable();
            });
        }

        if (! Schema::hasColumn('spin_items', 'variation_id')) {
            Schema::table('spin_items', function (Blueprint $table) {
                $table->unsignedBigInteger('variation_id')->nullable();
            });
        }

        if (! Schema::hasColumn('spin_logs', 'is_claimed')) {
            Schema::table('spin_logs', function (Blueprint $table) {
                $table->boolean('is_claimed')->default(false);
            });
        }

        if (! Schema::hasColumn('spin_logs', 'order_id')) {
            Schema::table('spin_logs', function (Blueprint $table) {
                $table->unsignedBigInteger('order_id')->nullable();
            });
        }

        if (! Schema::hasColumn('spin_logs', 'claimed_at')) {
            Schema::table('spin_logs', function (Blueprint $table) {
                $table->timestamp('claimed_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('spin_items', function (Blueprint $table) {
            $table->dropColumn(['product_id', 'variation_id']);
        });

        Schema::table('spin_logs', function (Blueprint $table) {
            $table->dropColumn(['is_claimed', 'order_id', 'claimed_at']);
        });
    }
};
