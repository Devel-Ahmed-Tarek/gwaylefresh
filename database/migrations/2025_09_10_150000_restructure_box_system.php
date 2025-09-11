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
        // إزالة الحجم والسعر من جدول boxes
        Schema::table('boxes', function (Blueprint $table) {
            $table->dropColumn(['size', 'price', 'sale_price']);
        });

        // إضافة حقول جديدة لجدول box_sizes
        Schema::table('box_sizes', function (Blueprint $table) {
            $table->decimal('weight_multiplier', 5, 2)->default(1.0)->after('size_code');  // مضاعف الوزن للحجم
            $table->decimal('total_weight', 8, 2)->nullable()->after('weight_multiplier'); // الوزن الإجمالي المتوقع
            $table->string('weight_unit')->default('kg')->after('total_weight');           // وحدة الوزن
        });

        // إضافة حقول جديدة لجدول box_items لدعم الأوزان المختلفة والتسعير
        Schema::table('box_items', function (Blueprint $table) {
            $table->decimal('base_weight', 8, 2)->default(0)->after('quantity');        // الوزن الأساسي للمنتج
            $table->decimal('weight_per_unit', 8, 2)->nullable()->after('base_weight'); // الوزن لكل وحدة
            $table->decimal('box_price', 10, 2)->nullable()->after('weight_per_unit');  // سعر المنتج داخل البوكس
            $table->decimal('box_sale_price', 10, 2)->nullable()->after('box_price');   // سعر التخفيض داخل البوكس
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // إعادة الحجم والسعر لجدول boxes
        Schema::table('boxes', function (Blueprint $table) {
            if (! Schema::hasColumn('boxes', 'size')) {
                $table->enum('size', ['small', 'medium', 'large', 'extra_large'])->default('medium');
            }
            if (! Schema::hasColumn('boxes', 'price')) {
                $table->decimal('price', 10, 2);
            }
            if (! Schema::hasColumn('boxes', 'sale_price')) {
                $table->decimal('sale_price', 10, 2)->nullable();
            }
        });

        // إزالة الحقول الجديدة من box_sizes
        Schema::table('box_sizes', function (Blueprint $table) {
            if (Schema::hasColumn('box_sizes', 'weight_multiplier')) {
                $table->dropColumn('weight_multiplier');
            }
            if (Schema::hasColumn('box_sizes', 'total_weight')) {
                $table->dropColumn('total_weight');
            }
            if (Schema::hasColumn('box_sizes', 'weight_unit')) {
                $table->dropColumn('weight_unit');
            }
        });

        // إزالة الحقول الجديدة من box_items
        Schema::table('box_items', function (Blueprint $table) {
            if (Schema::hasColumn('box_items', 'base_weight')) {
                $table->dropColumn('base_weight');
            }
            if (Schema::hasColumn('box_items', 'weight_per_unit')) {
                $table->dropColumn('weight_per_unit');
            }
            if (Schema::hasColumn('box_items', 'box_price')) {
                $table->dropColumn('box_price');
            }
            if (Schema::hasColumn('box_items', 'box_sale_price')) {
                $table->dropColumn('box_sale_price');
            }
        });
    }
};
