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
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('title'); // title (string)
            $table->text('description'); // description (string)
            $table->unsignedSmallInteger('number_of_paths'); // number_of_paths (int)
            $table->unsignedSmallInteger('number_of_beds'); // number_of_beds (int)
            $table->unsignedInteger('sqft'); // sqft (int)
            $table->decimal('price', 10, 2); // price (decimal)
            $table->boolean('is_available')->default(true); // is_available (boolean)
            $table->enum('category' , ['apartment' , 'villa']);
            $table->String('image_url');
            $table->string('district');
            $table->string('city');
            $table->decimal('averageRating', 2, 1)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};
