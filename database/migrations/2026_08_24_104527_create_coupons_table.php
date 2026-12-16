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
        Schema::create('coupons', function (Blueprint $table) {
         $table->id();
            $table->string('code')->unique();
            $table->string('name')->nullable();
            $table->enum('type', ['Welcome', 'First Booking', 'Festival', 'Birthday', 'Vendor', 'Custom']);
            $table->enum('discount_type', ['percentage', 'fixed_amount', 'free_delivery']);
            $table->decimal('discount_value', 10, 2);
            $table->decimal('min_order_amount', 10, 2)->default(0);
            $table->decimal('max_discount_amount', 10, 2)->nullable(); // For percentage caps
            $table->integer('usage_limit')->nullable(); // null = unlimited
            $table->integer('usage_count')->default(0);
            $table->date('start_date');
            $table->date('expiry_date');
            $table->enum('status', ['draft', 'active', 'scheduled', 'expired', 'disabled'])->default('draft');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
