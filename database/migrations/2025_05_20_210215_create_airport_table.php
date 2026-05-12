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
        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->string('icao_code')->nullable()->index();   // e.g., KLAF
            $table->string('faa_code')->nullable()->index();    // e.g., LAF
            $table->string('name');
            $table->string('city')->nullable();
            $table->string('state', 2)->nullable();              // Two-letter code
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->boolean('towered')->default(false);
            $table->boolean('public_use')->default(true);
            $table->integer('elevation_ft')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airport');
    }
};
