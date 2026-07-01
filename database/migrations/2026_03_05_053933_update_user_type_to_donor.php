<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'type')) {
            return;
        }

        DB::statement("UPDATE users SET type = 'donor' WHERE type = 'customer'");

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users MODIFY type ENUM('super-admin', 'admin', 'donor') DEFAULT 'donor'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('users', 'type')) {
            return;
        }

        DB::statement("UPDATE users SET type = 'customer' WHERE type = 'donor'");

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users MODIFY type ENUM('super-admin', 'admin', 'customer') DEFAULT 'customer'");
        }
    }
};
