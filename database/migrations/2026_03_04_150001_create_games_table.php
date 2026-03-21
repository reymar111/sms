<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained('games')->onDelete('cascade');
            $table->foreignId('team_home_id')->nullable()->constrained('teams')->onDelete('set null');
            $table->foreignId('team_away_id')->nullable()->constrained('teams')->onDelete('set null');
            $table->integer('round')->nullable();
            $table->dateTime('scheduled_at')->nullable();
            $table->string('venue', 150)->nullable();
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
