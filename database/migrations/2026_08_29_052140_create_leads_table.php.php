<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->string('title'); // e.g., "Wedding Reception in Vesu"
            $table->enum('lead_type', ['product_rental', 'event', 'service'])->default('product_rental');
            $table->enum('event_type', ['wedding', 'birthday', 'corporate', 'garba', 'navratri', 'other'])->nullable();
            $table->date('event_date')->nullable();
            $table->integer('guest_count')->nullable();
            $table->string('location'); // City/Area
            $table->string('pincode')->nullable();
            $table->decimal('budget_min', 12, 2)->nullable();
            $table->decimal('budget_max', 12, 2)->nullable();
            $table->text('description')->nullable(); // Overall requirement description
            $table->enum('status', ['draft', 'pending', 'approved', 'active', 'closed', 'cancelled'])->default('pending');
            $table->enum('moderation_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('contact_email')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'moderation_status']);
            $table->index('location');
            $table->index('event_date');
        });
    }

    public function down(): void {
        Schema::dropIfExists('leads');
    }
};
