<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lead_vendor_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('users')->cascadeOnDelete();
            $table->integer('match_score')->default(0);
            $table->timestamp('notified_at')->nullable();
            $table->boolean('vendor_viewed')->default(false);
            $table->boolean('vendor_quoted')->default(false);
            $table->timestamps();

            $table->unique(['lead_id', 'vendor_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('lead_vendor_matches');
    }
};
