<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'listing_type')) {
                $table->string('listing_type', 20)->default('rent')->after('rental_type'); // rent, buy, both
            }
            if (!Schema::hasColumn('products', 'sale_price')) {
                $table->decimal('sale_price', 10, 2)->nullable()->after('price_per_unit');
            }
            if (!Schema::hasColumn('products', 'combo_tag')) {
                $table->string('combo_tag', 80)->nullable()->after('is_featured'); // College Program, Baby Shower, Bridal Combo
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'status')) {
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved')->after('comment');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'order_type')) {
                $table->string('order_type', 20)->default('rent')->after('rental_type'); // rent, buy
            }
        });

        // Mark seeded/existing reviews as approved so existing product pages stay populated
        if (Schema::hasColumn('reviews', 'status')) {
            DB::table('reviews')->whereNull('status')->update(['status' => 'approved']);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['listing_type', 'sale_price', 'combo_tag'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'status')) {
                $table->dropColumn('status');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'order_type')) {
                $table->dropColumn('order_type');
            }
        });
    }
};
