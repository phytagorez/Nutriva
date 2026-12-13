<?php

namespace Database\Factories;

use App\Models\Alert;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alert>
 */
class AlertFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_id' => Site::factory(), 'device_id' => null, 'type' => 'water_level', 'severity' => 'warning', 'message' => 'Level air di bawah batas konfigurasi.', 'occurred_at' => now(), 'resolved_at' => null,
        ];
    }
}
