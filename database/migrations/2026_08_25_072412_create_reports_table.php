<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
          $table->id();
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade'); // Who reported
            $table->string('reportable_type'); // e.g., App\Models\Product, App\Models\User
            $table->unsignedBigInteger('reportable_id'); // ID of the product or user
            $table->string('reason'); // e.g., 'Fake Listing', 'Spam', 'Inappropriate'
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'investigating', 'resolved', 'dismissed'])->default('pending');
            $table->enum('action_taken', ['none', 'warning', 'content_removed', 'user_suspended', 'user_banned'])->default('none');
            $table->foreignId('moderator_id')->nullable()->constrained('users')->nullOnDelete(); // Admin who handled it
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
