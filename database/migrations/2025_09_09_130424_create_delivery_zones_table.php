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
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->json('areas');                                   // المناطق المشمولة
            $table->enum('delivery_type', ['instant', 'scheduled']); // فوري أو مجدول
            $table->json('delivery_days')->nullable();               // أيام التوصيل المجدول
            $table->time('delivery_start_time')->nullable();
            $table->time('delivery_end_time')->nullable();
            $table->decimal('delivery_fee', 8, 2)->default(0);
            $table->decimal('min_order_amount', 10, 2)->default(0);
            $table->integer('delivery_time_minutes')->default(30); // وقت التوصيل بالدقائق
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'delivery_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};
