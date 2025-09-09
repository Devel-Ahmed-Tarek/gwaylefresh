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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('box_id')->nullable()->constrained()->onDelete('set null');
            $table->string('item_name');                  // اسم المنتج وقت الطلب
            $table->decimal('quantity', 8, 2);            // الكمية
            $table->string('unit');                       // الوحدة
            $table->decimal('unit_price', 10, 2);         // سعر الوحدة
            $table->decimal('total_price', 10, 2);        // السعر الإجمالي
            $table->json('product_snapshot')->nullable(); // نسخة من بيانات المنتج وقت الطلب
            $table->timestamps();

            $table->index(['order_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};