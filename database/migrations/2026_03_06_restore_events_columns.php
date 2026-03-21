<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            if (!Schema::hasColumn('games', 'format')) {
                $table->enum('format', ['single_elimination', 'round_robin'])
                    ->default('single_elimination')
                    ->after('sport_id');
            }

            if (!Schema::hasColumn('games', 'status')) {
                $table->enum('status', ['upcoming', 'ongoing', 'completed'])
                    ->default('upcoming')
                    ->after('venue');
            }
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            if (Schema::hasColumn('games', 'format')) {
                $table->dropColumn('format');
            }
            if (Schema::hasColumn('games', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
