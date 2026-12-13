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
        Schema::create('telemetry', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->timestamp('measured_at');
            $table->timestamp('received_at');
            $table->decimal('ph', 5, 2)->nullable();
            $table->decimal('tds_ppm', 8, 2)->nullable();
            $table->decimal('water_level_percent', 5, 2)->nullable();
            $table->decimal('water_temperature_c', 5, 2)->nullable();
            $table->string('quality', 16)->default('invalid');
            $table->json('actuators')->nullable();
            $table->index(['device_id', 'measured_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telemetry');
    }
};
