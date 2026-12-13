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
        Schema::create('weather_forecasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('weather_fetch_id')->constrained()->cascadeOnDelete();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('condition');
            $table->decimal('temperature_c', 5, 2)->nullable();
            $table->unsignedTinyInteger('humidity_percent')->nullable();
            $table->decimal('wind_speed_kmh', 6, 2)->nullable();
            $table->index(['weather_fetch_id', 'starts_at', 'ends_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_forecasts');
    }
};
