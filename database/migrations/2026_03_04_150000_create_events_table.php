<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->foreignId('sport_id')->constrained()->onDelete('cascade');
            $table->enum('format', ['single_elimination', 'round_robin'])->default('single_elimination');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('venue', 150);
            $table->enum('status', ['upcoming', 'ongoing', 'completed'])->default('upcoming');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
