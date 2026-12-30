<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'is_property')) {
                $table->boolean('is_property')->default(false)->after('is_featured');
            }
            if (!Schema::hasColumn('products', 'property_type')) {
                $table->string('property_type', 80)->nullable()->after('is_property');
            }
            if (!Schema::hasColumn('products', 'bhk')) {
                $table->string('bhk', 50)->nullable()->after('property_type');
            }
            if (!Schema::hasColumn('products', 'area_sqft')) {
                $table->unsignedInteger('area_sqft')->nullable()->after('bhk');
            }
            if (!Schema::hasColumn('products', 'furnishing')) {
                $table->string('furnishing', 60)->nullable()->after('area_sqft');
            }
            if (!Schema::hasColumn('products', 'property_city')) {
                $table->string('property_city', 100)->nullable()->after('furnishing');
            }
            if (!Schema::hasColumn('products', 'property_locality')) {
                $table->string('property_locality', 150)->nullable()->after('property_city');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['is_property', 'property_type', 'bhk', 'area_sqft', 'furnishing', 'property_city', 'property_locality'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
