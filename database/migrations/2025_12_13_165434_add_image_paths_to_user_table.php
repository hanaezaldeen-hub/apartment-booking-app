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
        Schema::table('users', function (Blueprint $table) {
            // [1] إضافة عمود مسار صورة البروفايل
            // يجب أن يكون nullable لمنع إرسال خطأ "NULL value in non-nullable column" للصفوف الموجودة مسبقاً.
            $table->string('profile_image_path')->nullable()->after('phone_number');
            
            // [2] إضافة عمود مسار صورة الهوية
            $table->string('id_card_image_path')->nullable()->after('profile_image_path');
        });
    }


    public function down(): void
    {
       Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile_image_path');
            $table->dropColumn('id_card_image_path');
        });
    }
};  
