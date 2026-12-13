<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\WeatherFetch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WeatherFetch>
 */
class WeatherFetchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_id' => Site::factory(), 'adm4' => '35.09.01.2001',
            'successful' => true, 'produced_at' => now(), 'fetched_at' => now(),
        ];
    }
}
