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
        Schema::table('sections', function (Blueprint $table) {
            $table->string('name');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->integer('year_level');
            $table->integer('capacity');
            $table->string('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn(['name', 'department_id', 'year_level', 'capacity', 'description']);
        });
    }
};
