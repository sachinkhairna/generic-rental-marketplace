<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->id();

            // Customer checkout & unsubscribed seller defaults
            $table->decimal('default_buyer_fee_rate', 5, 2)->default(5.00);
            $table->decimal('inactive_sub_commission_rate', 5, 2)->default(15.00);
            $table->decimal('inactive_sub_flat_fee', 10, 2)->default(0.00);
            $table->boolean('apply_seller_commission_at_checkout')->default(false);

            // Festival offer global commission override (e.g., Diwali 5% for all sellers)
            $table->boolean('festival_offer_enabled')->default(false);
            $table->string('festival_offer_name', 120)->nullable();
            $table->decimal('festival_commission_rate', 5, 2)->nullable();
            $table->timestamp('festival_starts_at')->nullable();
            $table->timestamp('festival_ends_at')->nullable();
            $table->boolean('festival_override_custom_vendors')->default(false);

            // Emergency instant commission override (highest priority)
            $table->boolean('emergency_override_enabled')->default(false);
            $table->decimal('emergency_commission_rate', 5, 2)->nullable();
            $table->string('emergency_reason', 255)->nullable();
            $table->timestamp('emergency_activated_at')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'custom_commission_rate')) {
                $table->decimal('custom_commission_rate', 5, 2)->nullable()->after('upi_id');
            }
            if (!Schema::hasColumn('users', 'custom_commission_note')) {
                $table->string('custom_commission_note', 255)->nullable()->after('custom_commission_rate');
            }
            if (!Schema::hasColumn('users', 'custom_commission_expires_at')) {
                $table->timestamp('custom_commission_expires_at')->nullable()->after('custom_commission_note');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'commission_rate_applied')) {
                $table->decimal('commission_rate_applied', 5, 2)->nullable()->after('platform_fee');
            }
            if (!Schema::hasColumn('bookings', 'commission_source')) {
                $table->string('commission_source', 40)->nullable()->after('commission_rate_applied');
            }
            if (!Schema::hasColumn('bookings', 'platform_flat_fee')) {
                $table->decimal('platform_flat_fee', 10, 2)->default(0)->after('commission_source');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            foreach (['commission_rate_applied', 'commission_source', 'platform_flat_fee'] as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            foreach (['custom_commission_rate', 'custom_commission_note', 'custom_commission_expires_at'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('platform_settings');
    }
};
