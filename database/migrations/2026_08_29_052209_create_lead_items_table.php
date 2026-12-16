<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lead_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('item_name'); // e.g., "Plastic Chairs", "Wedding Stage"
            $table->integer('quantity')->default(1);
            $table->string('unit')->nullable(); // e.g., "pieces", "days", "hours"
            $table->text('specifications')->nullable(); // Color, size, specific requirements
            $table->decimal('estimated_price', 12, 2)->nullable();
            $table->timestamps();

            $table->index('category_id');
            $table->index('subcategory_id');
        });
    }

    public function down(): void {
        Schema::dropIfExists('lead_items');
    }
};
