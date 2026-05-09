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
        // تم تسميته user_booking وفقاً لتسميات Laravel القياسية للجداول المحورية
        Schema::create('user_booking', function (Blueprint $table) {
            // لا يحتاج الجدول المحوري إلى عمود id إذا لم يكن يحتوي على بيانات إضافية
            
            // العمودان يمثلان المفتاح الأساسي المركب
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // int FK
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            
            // جعل الزوج (user_id, booking_id) فريداً
            $table->primary(['user_id', 'booking_id']); 
            
            $table->timestamps(); // يمكن إضافة timestamps إذا لزم الأمر
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_booking');
    }
};