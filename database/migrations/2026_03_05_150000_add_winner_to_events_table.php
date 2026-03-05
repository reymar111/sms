<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('winner_team_id')->nullable()->constrained('teams')->onDelete('set null');
            $table->timestamp('winner_declared_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['winner_team_id']);
            $table->dropColumn(['winner_team_id', 'winner_declared_at']);
        });
    }
};
