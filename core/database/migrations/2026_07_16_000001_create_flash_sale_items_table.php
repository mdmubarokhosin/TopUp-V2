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
        Schema::create('flash_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('discount_price', 12, 2)->nullable(); // পুরাতন/ক্রস আউট প্রাইস
            $table->decimal('offer_price', 12, 2); // ফ্ল্যাশ সেল অফার প্রাইস
            $table->dateTime('ends_at')->nullable(); // মেয়াদ শেষের সময়
            $table->boolean('is_active')->default(true); // Enable/Disable
            $table->integer('order_column')->default(0); // একাধিক কার্ডের অর্ডারিং
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flash_sale_items');
    }
};
