<?php

namespace Database\Factories;

use App\Models\ActuatorEvent;
use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActuatorEvent>
 */
class ActuatorEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'device_id' => Device::factory(), 'actuator' => 'circulation', 'state' => 'off', 'source' => 'automatic', 'occurred_at' => now(),
        ];
    }
}
