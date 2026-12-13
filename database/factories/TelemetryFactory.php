<?php

namespace Database\Factories;

use App\Models\Device;
use App\Models\Telemetry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Telemetry>
 */
class TelemetryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'device_id' => Device::factory(), 'measured_at' => now(), 'received_at' => now(), 'ph' => 6.2, 'tds_factor' => 0.5,
            'tds_ppm' => 780, 'water_level_percent' => 75, 'water_temperature_c' => null, 'quality' => 'valid', 'actuators' => null,
        ];
    }
}
