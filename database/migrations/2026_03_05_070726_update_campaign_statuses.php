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
        if (! Schema::hasColumn('campaigns', 'status')) {
            return;
        }

        DB::statement("UPDATE campaigns SET status = 'upcoming' WHERE status = 'draft'");

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE campaigns MODIFY status ENUM('urgent', 'active', 'upcoming', 'completed') DEFAULT 'upcoming'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('campaigns', 'status')) {
            return;
        }

        DB::statement("UPDATE campaigns SET status = 'active' WHERE status = 'urgent'");
        DB::statement("UPDATE campaigns SET status = 'draft' WHERE status = 'upcoming'");

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE campaigns MODIFY status ENUM('draft', 'active', 'completed') DEFAULT 'draft'");
        }
    }
};
