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
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->text('requirements');
            $table->text('responsibilities');
            $table->enum('type', ['fulltime', 'parttime', 'freelance', 'internship']);
            $table->string('location');
            $table->string('salary_min')->nullable();
            $table->string('salary_max')->nullable();
            $table->enum('salary_type', ['hourly', 'daily', 'weekly', 'monthly', 'yearly'])->default('monthly');
            $table->text('benefits')->nullable(); // JSON format
            $table->text('skills_required')->nullable(); // JSON format
            $table->text('disability_friendly_features')->nullable(); // JSON format
            $table->enum('experience_level', ['entry', 'junior', 'mid', 'senior', 'expert'])->default('entry');
            $table->enum('education_level', ['sd', 'smp', 'sma', 'd3', 's1', 's2', 's3'])->nullable();
            $table->integer('vacancy_count')->default(1);
            $table->enum('status', ['active', 'inactive', 'closed'])->default('active');
            $table->timestamp('deadline')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
}; 