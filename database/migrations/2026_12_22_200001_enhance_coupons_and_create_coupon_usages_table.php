<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            if (!Schema::hasColumn('coupons', 'applicable_to')) {
                $table->string('applicable_to', 30)->default('all')->after('type'); // all, customer_booking, subscription_plan, advertisement_package
            }
            if (!Schema::hasColumn('coupons', 'per_user_limit')) {
                $table->unsignedInteger('per_user_limit')->default(1)->after('usage_limit');
            }
            if (!Schema::hasColumn('coupons', 'first_order_only')) {
                $table->boolean('first_order_only')->default(false)->after('per_user_limit');
            }
            if (!Schema::hasColumn('coupons', 'discount_funded_by')) {
                $table->string('discount_funded_by', 20)->default('platform')->after('first_order_only'); // platform, vendor
            }
        });

        if (!Schema::hasTable('coupon_usages')) {
            Schema::create('coupon_usages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('coupon_id')->constrained('coupons')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->nullableMorphs('redeemable'); // Booking, VendorSubscription, Advertisement
                $table->string('context', 30);
                $table->decimal('discount_amount', 10, 2)->default(0);
                $table->timestamp('used_at')->nullable();
                $table->timestamps();

                $table->index(['coupon_id', 'user_id']);
            });
        }

        Schema::table('payment_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_transactions', 'coupon_id')) {
                $table->foreignId('coupon_id')->nullable()->after('user_id')->constrained('coupons')->nullOnDelete();
            }
            if (!Schema::hasColumn('payment_transactions', 'coupon_code')) {
                $table->string('coupon_code', 50)->nullable()->after('coupon_id');
            }
            if (!Schema::hasColumn('payment_transactions', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('amount');
            }
        });

        Schema::table('vendor_subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_subscriptions', 'coupon_id')) {
                $table->foreignId('coupon_id')->nullable()->after('payment_transaction_id')->constrained('coupons')->nullOnDelete();
            }
            if (!Schema::hasColumn('vendor_subscriptions', 'coupon_code')) {
                $table->string('coupon_code', 50)->nullable()->after('coupon_id');
            }
            if (!Schema::hasColumn('vendor_subscriptions', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('amount_paid');
            }
        });

        Schema::table('advertisements', function (Blueprint $table) {
            if (!Schema::hasColumn('advertisements', 'coupon_id')) {
                $table->foreignId('coupon_id')->nullable()->after('payment_transaction_id')->constrained('coupons')->nullOnDelete();
            }
            if (!Schema::hasColumn('advertisements', 'coupon_code')) {
                $table->string('coupon_code', 50)->nullable()->after('coupon_id');
            }
            if (!Schema::hasColumn('advertisements', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('amount');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'coupon_id')) {
                $table->foreignId('coupon_id')->nullable()->after('vendor_id')->constrained('coupons')->nullOnDelete();
            }
            if (!Schema::hasColumn('bookings', 'coupon_code')) {
                $table->string('coupon_code', 50)->nullable()->after('coupon_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'coupon_id')) {
                $table->dropConstrainedForeignId('coupon_id');
            }
            if (Schema::hasColumn('bookings', 'coupon_code')) {
                $table->dropColumn('coupon_code');
            }
        });

        foreach (['advertisements', 'vendor_subscriptions', 'payment_transactions'] as $tbl) {
            Schema::table($tbl, function (Blueprint $table) use ($tbl) {
                if (Schema::hasColumn($tbl, 'coupon_id')) {
                    $table->dropConstrainedForeignId('coupon_id');
                }
                foreach (['coupon_code', 'discount_amount'] as $col) {
                    if (Schema::hasColumn($tbl, $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        Schema::dropIfExists('coupon_usages');

        Schema::table('coupons', function (Blueprint $table) {
            foreach (['applicable_to', 'per_user_limit', 'first_order_only', 'discount_funded_by'] as $col) {
                if (Schema::hasColumn('coupons', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
