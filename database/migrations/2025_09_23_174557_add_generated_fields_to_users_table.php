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
            $table->string('generated_id')->nullable()->unique()->comment('Auto-generated 8-digit ID for students/faculty');
            $table->string('original_password')->nullable()->comment('Original generated password for registrar reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['generated_id', 'original_password']);
        });
    }
};
