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
        Schema::create('advertisement_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('ad_type'); // Featured Product, Category Banner, Homepage Banner, Featured Vendor, Search Promotion
            $table->string('icon', 20)->nullable();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('duration_days')->default(7);
            $table->unsignedInteger('max_concurrent_slots')->nullable(); // null = unlimited
            $table->boolean('requires_admin_approval')->default(true);
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('status', 20)->default('active'); // active, suspended
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisement_packages');
    }
};
