<?php

namespace Database\Factories;

use App\Models\Device;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_id' => Site::factory(), 'code' => fake()->unique()->bothify('ESP-####??'), 'name' => 'Tandon 01', 'last_seen_at' => null, 'reported_mode' => null,
        ];
    }
}
