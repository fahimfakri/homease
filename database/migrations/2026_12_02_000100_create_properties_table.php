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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landlord_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('type', 20); // room, apartment, house
            $table->decimal('price_per_month', 10, 2); // RM
            $table->string('state', 100);
            $table->string('city', 100);
            $table->text('area'); // area/address without exact unit number
            $table->unsignedTinyInteger('bedrooms')->default(1);
            $table->unsignedTinyInteger('bathrooms')->default(1);
            $table->string('furnishing', 20)->default('unfurnished'); // unfurnished, partly, fully
            $table->string('gender_preference', 20)->default('any'); // any, male only, female only (rooms)
            $table->date('available_from')->nullable();
            $table->string('status', 20)->default('available'); // available, rented
            $table->boolean('is_verified')->default(false);
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_sample')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
