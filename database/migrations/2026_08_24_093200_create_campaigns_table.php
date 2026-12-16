<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
             $table->string('banner_image')->nullable();
            $table->enum('type', ['Festival', 'Seasonal', 'Flash Sale', 'Weekend Offer']);
            $table->enum('discount_type', ['Percentage', 'Fixed Amount', 'Free Delivery']);
            $table->decimal('discount_value', 10, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('target_cities')->nullable(); // Comma separated or JSON
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'scheduled', 'active', 'completed', 'cancelled'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('campaigns'); }
};
