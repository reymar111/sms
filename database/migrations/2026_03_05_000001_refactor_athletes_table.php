<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop the sport_id foreign key constraint
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropForeign(['sport_id']);
            $table->dropColumn(['sport_id']);
        });

        // Create athlete_sport pivot table for many-to-many relationship
        Schema::create('athlete_sport', function (Blueprint $table) {
            $table->id();
            $table->foreignId('athlete_id')->constrained('athletes')->onDelete('cascade');
            $table->foreignId('sport_id')->constrained('sports')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['athlete_id', 'sport_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('athlete_sport');

        Schema::table('athletes', function (Blueprint $table) {
            $table->foreignId('sport_id')->nullable()->after('status')->constrained('sports')->onDelete('set null');
        });
    }
};
