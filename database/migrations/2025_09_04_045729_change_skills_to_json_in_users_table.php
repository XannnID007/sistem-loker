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
            // Change skills field to JSON type
            $table->json('skills')->nullable()->change();
            // Change certificates field to JSON type
            $table->json('certificates')->nullable()->change();
            // Change preferences field to JSON type
            $table->json('preferences')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert skills field back to text type
            $table->text('skills')->nullable()->change();
            // Revert certificates field back to text type
            $table->text('certificates')->nullable()->change();
            // Revert preferences field back to text type
            $table->text('preferences')->nullable()->change();
        });
    }
};
