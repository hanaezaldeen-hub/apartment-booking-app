<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            // user_id (FK) - المستخدم الكاتب
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // apartment_id (FK) - الشقة المقيّمة
            $table->foreignId('apartment_id')->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('rating'); // rating (int) - من 1 إلى 5
            $table->text('comment')->nullable(); // comment (text)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
