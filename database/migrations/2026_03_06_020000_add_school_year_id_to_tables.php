<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('school_year_id')->nullable()->constrained('school_years')->onDelete('set null');
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->foreignId('school_year_id')->nullable()->constrained('school_years')->onDelete('set null');
        });

        Schema::table('athletes', function (Blueprint $table) {
            $table->foreignId('school_year_id')->nullable()->constrained('school_years')->onDelete('set null');
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->foreignId('school_year_id')->nullable()->constrained('school_years')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['school_year_id']);
            $table->dropColumn('school_year_id');
        });

        Schema::table('athletes', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['school_year_id']);
            $table->dropColumn('school_year_id');
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['school_year_id']);
            $table->dropColumn('school_year_id');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['school_year_id']);
            $table->dropColumn('school_year_id');
        });
    }
};
