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
     Schema::create('favorites', function (Blueprint $table) {
            $table->id();

            // ✅ الحل للمشكلة: استخدام foreignId()
            $table->foreignId('user_id')
                  ->constrained() // يتوقع جدول 'users'
                  ->onDelete('cascade');

            $table->foreignId('apartment_id')
                  ->constrained() // يتوقع جدول 'apartments'
                  ->onDelete('cascade');
                  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
