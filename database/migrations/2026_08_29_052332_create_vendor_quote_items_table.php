<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vendor_quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained('vendor_quotes')->cascadeOnDelete();
            $table->foreignId('lead_item_id')->constrained('lead_items')->cascadeOnDelete();
            $table->string('item_description'); // Vendor's description of what they'll provide
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 12, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('vendor_quote_items');
    }
};
