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
        Schema::table('applications', function (Blueprint $table) {
            // Add interview fields if they don't exist
            if (!Schema::hasColumn('applications', 'interview_type')) {
                $table->enum('interview_type', ['online', 'offline', 'phone'])->nullable()->after('interview_scheduled_at');
            }
            if (!Schema::hasColumn('applications', 'interview_date')) {
                $table->date('interview_date')->nullable()->after('interview_type');
            }
            if (!Schema::hasColumn('applications', 'interview_time')) {
                $table->time('interview_time')->nullable()->after('interview_date');
            }
            if (!Schema::hasColumn('applications', 'interview_duration')) {
                $table->integer('interview_duration')->nullable()->after('interview_time')->comment('Duration in minutes');
            }
            if (!Schema::hasColumn('applications', 'interview_location')) {
                $table->string('interview_location')->nullable()->after('interview_duration');
            }
            if (!Schema::hasColumn('applications', 'interviewer_name')) {
                $table->string('interviewer_name')->nullable()->after('interview_location');
            }
            if (!Schema::hasColumn('applications', 'interview_instructions')) {
                $table->text('interview_instructions')->nullable()->after('interviewer_name');
            }
            if (!Schema::hasColumn('applications', 'interview_notes')) {
                $table->text('interview_notes')->nullable()->after('interview_instructions');
            }
            if (!Schema::hasColumn('applications', 'interview_status')) {
                $table->enum('interview_status', ['scheduled', 'confirmed', 'completed', 'cancelled'])->nullable()->after('interview_notes');
            }
            
            // Add disability support fields if they don't exist
            if (!Schema::hasColumn('applications', 'disability_type')) {
                $table->string('disability_type')->nullable()->after('additional_info');
            }
            if (!Schema::hasColumn('applications', 'accessibility_needs')) {
                $table->text('accessibility_needs')->nullable()->after('disability_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'interview_type',
                'interview_date', 
                'interview_time',
                'interview_duration',
                'interview_location',
                'interviewer_name',
                'interview_instructions',
                'interview_notes',
                'interview_status',
                'disability_type',
                'accessibility_needs'
            ]);
        });
    }
};
