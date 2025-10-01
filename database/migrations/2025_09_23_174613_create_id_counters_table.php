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
        Schema::create('id_counters', function (Blueprint $table) {
            $table->id();
            $table->integer('year')->comment('Year for the counter');
            $table->string('type')->comment('Type: student, faculty');
            $table->integer('counter')->default(0)->comment('Sequential counter for that year and type');
            $table->timestamps();
            
            $table->unique(['year', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('id_counters');
    }
};
