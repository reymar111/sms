<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignId('sport_id')->nullable()->constrained('sports')->onDelete('set null');
            $table->unsignedInteger('quantity')->default(0);
            $table->enum('condition', ['good', 'fair', 'damaged'])->default('good');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
