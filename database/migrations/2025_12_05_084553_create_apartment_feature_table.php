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
      // ملف create_apartment_feature_table
Schema::create('apartment_feature', function (Blueprint $table) {
    // المفتاح الخارجي لجدول الشقق
    $table->foreignId('apartment_id')->constrained()->onDelete('cascade');
    // المفتاح الخارجي لجدول الميزات
    $table->foreignId('feature_id')->constrained()->onDelete('cascade');
    // جعل الزوج (apartment_id, feature_id) مفتاحاً أساسياً لمنع التكرار
    $table->primary(['apartment_id', 'feature_id']); 
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartment_feature');
    }
};
