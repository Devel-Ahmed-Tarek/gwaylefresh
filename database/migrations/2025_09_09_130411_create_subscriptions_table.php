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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('box_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['weekly', 'bi_weekly'])->default('weekly');
            $table->enum('status', ['active', 'paused', 'cancelled'])->default('active');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->date('next_delivery_date');
            $table->json('delivery_days');            // أيام التوصيل [1,2,3,4,5,6,7]
            $table->json('custom_items')->nullable(); // منتجات مخصصة
            $table->decimal('total_price', 10, 2);
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['next_delivery_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
