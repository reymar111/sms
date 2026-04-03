<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('department_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained('games')->onDelete('cascade');
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->unsignedTinyInteger('placement'); // 1=1st, 2=2nd, 3=3rd, 4=4th
            $table->unsignedTinyInteger('points');    // 10, 7, 4, 1
            $table->foreignId('school_year_id')->nullable()->constrained('school_years')->onDelete('set null');
            $table->timestamps();

            $table->unique(['game_id', 'department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('department_placements');
    }
};
