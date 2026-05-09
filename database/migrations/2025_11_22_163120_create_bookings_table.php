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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id(); // int PK
            $table->string('full_Name');
            $table->string('phone_number');
            $table->foreignId('tenant_id')->constrained('users')->comment('المستأجر الذي قام بالحجز')->onDelete('cascade'); // int FK
            $table->foreignId('apartment_id')->constrained('apartments')->onDelete('cascade'); // int FK
            $table->date('start_date'); // date
            $table->date('end_date'); // date
            $table->string('status')->default('pending')->comment('pending, rejected, accepted'); // string
            $table->timestamps();
            $table->unique(['apartment_id' , 'start_date' , 'end_date']);
            // إضافة قيود للتأكد من عدم تداخل التواريخ لنفس الشقة
            // (هذا القيد يُفضل التعامل معه في مستوى التطبيق أو قاعدة البيانات، لكن سنضيفه هنا لتحديد الحقول)
            // $table->unique(['apartment_id', 'start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};