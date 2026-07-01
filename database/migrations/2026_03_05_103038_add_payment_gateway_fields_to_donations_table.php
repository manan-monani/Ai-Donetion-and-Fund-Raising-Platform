<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('currency_code', 3)->nullable()->after('amount');
            $table->timestamp('verified_at')->nullable()->after('status');
        });

        DB::table('donations')
            ->whereIn('payment_method', ['bkash', 'nagad'])
            ->update(['payment_method' => 'bank']);

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY payment_method ENUM('bank', 'stripe', 'paypal') NOT NULL");
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE donations DROP CONSTRAINT IF EXISTS donations_payment_method_check');
            DB::statement('ALTER TABLE donations ALTER COLUMN payment_method TYPE VARCHAR(20)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['currency_code', 'verified_at']);
        });

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY payment_method ENUM('bkash', 'nagad', 'bank') NOT NULL");
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE donations DROP CONSTRAINT IF EXISTS donations_payment_method_check');
            DB::statement('ALTER TABLE donations ALTER COLUMN payment_method TYPE VARCHAR(20)');
            DB::statement("ALTER TABLE donations ADD CONSTRAINT donations_payment_method_check CHECK (payment_method IN ('bkash', 'nagad', 'bank'))");
        }
    }
};
