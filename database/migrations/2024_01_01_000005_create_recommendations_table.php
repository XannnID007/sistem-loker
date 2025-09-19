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
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('job_id')->constrained('job_listings')->onDelete('cascade');
            $table->decimal('similarity_score', 5, 4)->default(0); // Score dari 0-1
            $table->text('matching_reasons')->nullable(); // JSON format untuk alasan kecocokan
            $table->boolean('is_viewed')->default(false);
            $table->boolean('is_applied')->default(false);
            $table->timestamp('viewed_at')->nullable();
            $table->timestamps();
            
            // Ensure one recommendation per user per job
            $table->unique(['user_id', 'job_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
}; 