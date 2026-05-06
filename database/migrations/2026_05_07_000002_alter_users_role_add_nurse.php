<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','coach','nurse') NOT NULL DEFAULT 'coach'");
    }

    public function down(): void
    {
        DB::statement("UPDATE users SET role = 'coach' WHERE role = 'nurse'");
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','coach') NOT NULL DEFAULT 'coach'");
    }
};
