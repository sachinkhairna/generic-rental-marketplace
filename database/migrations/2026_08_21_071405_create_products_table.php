<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Relationships
            $table->foreignId('vendor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            // Basic Info
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->json('images')->nullable(); // Array of image paths
            $table->string('video_url')->nullable(); // Video URL (YouTube/Vimeo or uploaded)
    $table->enum('video_type', ['youtube', 'vimeo', 'uploaded'])->nullable();
            // Rental Details
            $table->string('rental_type'); // hourly, daily, weekly, monthly, event_based
            $table->decimal('price_per_unit', 10, 2);
            $table->decimal('security_deposit', 10, 2)->default(0);
            $table->integer('available_quantity')->default(1);
            // Status & Visibility
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('active'); // active, inactive, out_of_stock
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
