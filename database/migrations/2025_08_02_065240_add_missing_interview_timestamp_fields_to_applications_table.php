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
            // Add missing interview timestamp fields
            $table->timestamp('interview_confirmed_at')->nullable()->after('interview_status');
            $table->timestamp('interview_completed_at')->nullable()->after('interview_confirmed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'interview_confirmed_at',
                'interview_completed_at'
            ]);
        });
    }
};
