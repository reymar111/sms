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
        Schema::create('athletes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('email', 255)->unique();
            $table->string('photo', 255)->nullable();
            $table->foreignId('program_id')->nullable()->constrained('programs')->onDelete('set null');
            $table->enum('year_level', ['1st', '2nd', '3rd', '4th']);
            $table->foreignId('sport_id')->nullable()->constrained('sports')->onDelete('set null');
            $table->enum('status', ['pending', 'approved', 'rejected', 'inactive', 'disqualified'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('athletes');
    }
};
