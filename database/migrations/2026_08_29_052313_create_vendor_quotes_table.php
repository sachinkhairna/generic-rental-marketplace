<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vendor_quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('total_amount', 12, 2);
            $table->text('proposal')->nullable(); // Vendor's message/proposal
            $table->text('includes')->nullable(); // What's included (JSON or text)
            $table->date('valid_until')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected', 'expired'])->default('pending');
            $table->integer('match_score')->default(0); // 0-100
            $table->timestamps();

            $table->index(['lead_id', 'vendor_id']);
            $table->unique(['lead_id', 'vendor_id']); // One quote per vendor per lead
        });
    }

    public function down(): void {
        Schema::dropIfExists('vendor_quotes');
    }
};
