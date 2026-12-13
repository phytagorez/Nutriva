<?php

namespace Database\Factories;

use App\Models\WeatherFetch;
use App\Models\WeatherForecast;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WeatherForecast>
 */
class WeatherForecastFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'weather_fetch_id' => WeatherFetch::factory(), 'starts_at' => now()->startOfHour(), 'ends_at' => now()->startOfHour()->addHours(3), 'condition' => 'Berawan', 'temperature_c' => 28, 'humidity_percent' => 75, 'wind_speed_kmh' => 6,
        ];
    }
}
