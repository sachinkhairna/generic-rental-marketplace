<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
        
        // 👇 हे बदला: nullable() add करा
        $table->foreignId('vendor_id')->nullable()->constrained('users')->onDelete('cascade');
        
        $table->string('title');
        $table->enum('type', ['Homepage Banner', 'Category Banner', 'Featured Product', 'Featured Vendor', 'Search Promotion', 'Campaign']);
        $table->foreignId('target_category_id')->nullable()->constrained('categories')->onDelete('set null');
        $table->foreignId('target_product_id')->nullable()->constrained('products')->onDelete('set null');
        $table->date('start_date');
        $table->date('end_date');
        
        // 👇 हे बदला: nullable() add करा
        $table->decimal('amount', 10, 2)->nullable(); 
        
        $table->enum('status', ['draft', 'pending', 'active', 'expired', 'rejected'])->default('pending');
        $table->string('image_url')->nullable();
        $table->integer('views')->default(0);
        $table->integer('clicks')->default(0);
        $table->timestamps();
        $table->softDeletes();
        });
    }

    public function down(): void {
        Schema::dropIfExists('advertisements');
    }
};