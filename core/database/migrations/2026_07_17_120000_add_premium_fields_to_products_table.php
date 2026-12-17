<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'is_premium')) {
                $table->boolean('is_premium')->default(0)->after('status');
            }
            if (!Schema::hasColumn('products', 'premium_unlock_target')) {
                $table->decimal('premium_unlock_target', 16, 2)->default(0.00)->after('is_premium');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'premium_unlock_target')) {
                $table->dropColumn('premium_unlock_target');
            }
            if (Schema::hasColumn('products', 'is_premium')) {
                $table->dropColumn('is_premium');
            }
        });
    }
};
