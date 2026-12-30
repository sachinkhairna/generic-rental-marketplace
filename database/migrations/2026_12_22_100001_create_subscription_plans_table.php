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
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('billing_cycle')->default('monthly'); // trial, monthly, quarterly, yearly, lifetime
            $table->unsignedInteger('duration_days')->default(30);
            $table->unsignedInteger('trial_days')->default(0);
            $table->decimal('commission_rate', 5, 2)->default(15.00);
            $table->unsignedInteger('max_products')->nullable(); // null = unlimited
            $table->unsignedInteger('max_leads_per_month')->nullable(); // null = unlimited
            $table->unsignedInteger('max_featured_products')->default(0);
            $table->json('features')->nullable();
            $table->json('limitations')->nullable();
            $table->string('badge_color', 30)->default('blue');
            $table->string('razorpay_plan_id')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('status', 20)->default('active'); // active, suspended, draft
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
        Schema::dropIfExists('subscription_plans');
    }
};
