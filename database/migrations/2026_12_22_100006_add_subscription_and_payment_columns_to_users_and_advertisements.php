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
            if (!Schema::hasColumn('users', 'has_used_trial')) {
                $table->boolean('has_used_trial')->default(false)->after('loyalty_tier_id');
            }
            if (!Schema::hasColumn('users', 'razorpay_customer_id')) {
                $table->string('razorpay_customer_id')->nullable()->after('has_used_trial');
            }
        });

        Schema::table('advertisements', function (Blueprint $table) {
            if (!Schema::hasColumn('advertisements', 'ad_package_id')) {
                $table->foreignId('ad_package_id')->nullable()->after('vendor_id')
                    ->constrained('advertisement_packages')->nullOnDelete();
            }
            if (!Schema::hasColumn('advertisements', 'payment_transaction_id')) {
                $table->foreignId('payment_transaction_id')->nullable()->after('ad_package_id')
                    ->constrained('payment_transactions')->nullOnDelete();
            }
            if (!Schema::hasColumn('advertisements', 'payment_status')) {
                $table->string('payment_status', 30)->default('unpaid')->after('amount');
            }
            if (!Schema::hasColumn('advertisements', 'gst_amount')) {
                $table->decimal('gst_amount', 10, 2)->default(0)->after('amount');
            }
            if (!Schema::hasColumn('advertisements', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->default(0)->after('gst_amount');
            }
            if (!Schema::hasColumn('advertisements', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advertisements', function (Blueprint $table) {
            if (Schema::hasColumn('advertisements', 'ad_package_id')) {
                $table->dropConstrainedForeignId('ad_package_id');
            }
            if (Schema::hasColumn('advertisements', 'payment_transaction_id')) {
                $table->dropConstrainedForeignId('payment_transaction_id');
            }
            foreach (['payment_status', 'gst_amount', 'total_amount', 'rejection_reason'] as $col) {
                if (Schema::hasColumn('advertisements', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            foreach (['has_used_trial', 'razorpay_customer_id'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
