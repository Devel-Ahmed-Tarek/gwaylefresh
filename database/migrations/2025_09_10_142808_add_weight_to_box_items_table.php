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
        Schema::table('box_items', function (Blueprint $table) {
            $table->decimal('weight', 8, 2)->nullable()->after('quantity'); // الوزن بالكيلوغرام
            $table->string('weight_unit')->default('kg')->after('weight');  // وحدة الوزن (kg, g, lb)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('box_items', function (Blueprint $table) {
            $table->dropColumn(['weight', 'weight_unit']);
        });
    }
};
