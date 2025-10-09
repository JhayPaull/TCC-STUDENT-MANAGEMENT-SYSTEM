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
        Schema::table('students', function (Blueprint $table) {
            $table->string('student_id')->unique()->nullable()->comment('Auto-generated 8-digit student ID');
            // SQLite doesn't support dropping columns directly, so we'll just add the student_id
            // The email column will remain for now
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('student_id');
            // We won't re-add the email column as it should already exist
        });
    }
};