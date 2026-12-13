<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\WeatherForecastFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $weather_fetch_id
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable $ends_at
 * @property string $condition
 * @property float|null $temperature_c
 * @property int|null $humidity_percent
 * @property float|null $wind_speed_kmh
 */
#[Fillable(['weather_fetch_id', 'starts_at', 'ends_at', 'condition', 'temperature_c', 'humidity_percent', 'wind_speed_kmh'])]
class WeatherForecast extends Model
{
    /** @use HasFactory<WeatherForecastFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'temperature_c' => 'float',
            'humidity_percent' => 'integer',
            'wind_speed_kmh' => 'float',
        ];
    }
}
