<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('customer_profiles') && ! Schema::hasTable('donor_profiles')) {
            Schema::rename('customer_profiles', 'donor_profiles');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('donor_profiles') && ! Schema::hasTable('customer_profiles')) {
            Schema::rename('donor_profiles', 'customer_profiles');
        }
    }
};
