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
        Schema::table('users', function (Blueprint $table) {
            // Add missing fields for mitra if they don't exist
            if (!Schema::hasColumn('users', 'npwp')) {
                $table->string('npwp')->nullable();
            }
            if (!Schema::hasColumn('users', 'business_field')) {
                $table->string('business_field')->nullable();
            }
            if (!Schema::hasColumn('users', 'company_address')) {
                $table->text('company_address')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['npwp', 'business_field', 'company_address']);
        });
    }
};
