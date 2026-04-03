<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->enum('bracket', ['winners', 'losers', 'grand_final'])->default('winners')->after('round');
            $table->integer('match_number')->nullable()->after('bracket');
        });
    }

    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn(['bracket', 'match_number']);
        });
    }
};
