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
           $table->id();
            $table->string('booking_number')->unique(); // e.g., BK-2026-0001

            // Relationships
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            // Rental Details
            $table->string('rental_type'); // hourly, daily, weekly, monthly, event_based
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('quantity')->default(1);

            // Financials
            $table->decimal('price_per_unit', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('security_deposit', 10, 2)->default(0);
            $table->decimal('delivery_charge', 10, 2)->default(0);
            $table->decimal('platform_fee', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('vendor_payout', 10, 2); // Total - (Platform Fee + Tax)

            // Status & Payment
            $table->enum('status', ['pending', 'confirmed', 'active', 'completed', 'cancelled', 'rejected'])->default('pending');
            $table->enum('payment_status', ['pending', 'paid', 'refunded', 'partial'])->default('pending');
            $table->string('payment_method')->nullable(); // razorpay, stripe, wallet, cod
            $table->string('transaction_id')->nullable();
            $table->timestamp('paid_at')->nullable();

            // Delivery & Notes
            $table->text('delivery_address')->nullable();
            $table->decimal('delivery_latitude', 10, 8)->nullable();
            $table->decimal('delivery_longitude', 11, 8)->nullable();
            $table->timestamp('scheduled_time')->nullable();
            $table->text('delivery_notes')->nullable();
            $table->text('vendor_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('rejection_message')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for faster queries
            $table->index(['status', 'payment_status']);
            $table->index(['start_date', 'end_date']);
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
