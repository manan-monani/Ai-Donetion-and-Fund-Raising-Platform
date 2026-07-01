<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->decimal('target_amount', 12, 2)->unsigned();
            $table->decimal('collected_amount', 12, 2)->unsigned()->default(0);
            $table->string('cover_image')->nullable();
            $table->enum('status', ['urgent', 'active', 'upcoming', 'completed'])->default('upcoming');
            $table->date('deadline')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
