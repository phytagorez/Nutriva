<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\TelemetryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $device_id
 * @property CarbonImmutable $measured_at
 * @property CarbonImmutable $received_at
 * @property float|null $ph
 * @property float|null $tds_factor
 * @property float|null $tds_ppm
 * @property float|null $water_level_percent
 * @property float|null $water_temperature_c
 * @property string $quality
 * @property array<string, string|null>|null $actuators
 */
#[Fillable(['device_id', 'measured_at', 'received_at', 'ph', 'tds_ppm', 'tds_factor', 'water_level_percent', 'water_temperature_c', 'quality', 'actuators'])]
class Telemetry extends Model
{
    /** @use HasFactory<TelemetryFactory> */
    use HasFactory;

    protected $table = 'telemetry';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'measured_at' => 'immutable_datetime',
            'received_at' => 'immutable_datetime',
            'ph' => 'float',
            'tds_ppm' => 'float',
            'tds_factor' => 'float',
            'water_level_percent' => 'float',
            'water_temperature_c' => 'float',
            'actuators' => 'array',
        ];
    }
}
