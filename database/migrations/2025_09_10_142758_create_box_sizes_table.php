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
        Schema::create('box_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('box_id')->constrained()->onDelete('cascade');
            $table->string('size_name');                      // مثل: صغير، متوسط، كبير، كبير جداً
            $table->string('size_code');                      // مثل: small, medium, large, xl
            $table->decimal('price', 10, 2);                  // سعر هذا الحجم
            $table->decimal('sale_price', 10, 2)->nullable(); // سعر التخفيض
            $table->text('description_ar')->nullable();       // وصف بالعربية
            $table->text('description_en')->nullable();       // وصف بالإنجليزية
            $table->integer('sort_order')->default(0);        // ترتيب العرض
            $table->boolean('is_active')->default(true);      // نشط أم لا
            $table->boolean('is_featured')->default(false);   // مميز أم لا
            $table->timestamps();

            // Indexes
            $table->index(['box_id', 'size_code']);
            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('box_sizes');
    }
};
