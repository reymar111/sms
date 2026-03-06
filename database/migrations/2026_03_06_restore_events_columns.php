<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Add back the format and status columns if they don't exist
            if (!Schema::hasColumn('events', 'format')) {
                $table->enum('format', ['single_elimination', 'round_robin'])
                    ->default('single_elimination')
                    ->after('sport_id');
            }
            
            if (!Schema::hasColumn('events', 'status')) {
                $table->enum('status', ['upcoming', 'ongoing', 'completed'])
                    ->default('upcoming')
                    ->after('venue');
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'format')) {
                $table->dropColumn('format');
            }
            if (Schema::hasColumn('events', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
