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
        Schema::table('enrollments', function (Blueprint $table) {
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('subject_id');
            $table->date('enrollment_date');
            $table->string('academic_year', 20);
            $table->enum('semester', ['1st', '2nd', 'Summer']);
            $table->enum('status', ['active', 'completed', 'dropped', 'withdrawn'])->default('active');
            
            // Add foreign key constraints
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            
            // Add unique constraint to prevent duplicate enrollments
            $table->unique(['student_id', 'subject_id', 'academic_year', 'semester'], 'unique_enrollment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['subject_id']);
            $table->dropUnique('unique_enrollment');
            $table->dropColumn([
                'student_id',
                'subject_id', 
                'enrollment_date',
                'academic_year',
                'semester',
                'status'
            ]);
        });
    }
};
