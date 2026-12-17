<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 🔗 Product Link System
     * external_link  -> অ্যাডমিন থেকে সেট করা এক্সটার্নাল লিংক, ইউজার সাইট থেকে ক্লিক করলে এখানে যাবে
     * link_enabled   -> এই প্রোডাক্টের লিংক অন/অফ (অফ বা Normal করলে আগের মতো topup/checkout এ যাবে)
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'external_link')) {
                $table->string('external_link', 1000)->nullable()->after('premium_unlock_target');
            }
            if (!Schema::hasColumn('products', 'link_enabled')) {
                $table->boolean('link_enabled')->default(0)->after('external_link');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'link_enabled')) {
                $table->dropColumn('link_enabled');
            }
            if (Schema::hasColumn('products', 'external_link')) {
                $table->dropColumn('external_link');
            }
        });
    }
};
