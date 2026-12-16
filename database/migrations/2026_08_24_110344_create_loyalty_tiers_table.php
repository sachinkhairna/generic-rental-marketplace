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
        Schema::create('loyalty_tiers', function (Blueprint $table) {
           $table->id();
            $table->string('name'); // e.g., Bronze, Silver, Gold, Platinum
            $table->integer('min_bookings')->default(0);
            $table->integer('max_bookings')->nullable(); // null = unlimited
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->text('benefits')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_tiers');
    }
};
