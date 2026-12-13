<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\WeatherFetchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $adm4
 * @property int $site_id
 * @property bool $successful
 * @property CarbonImmutable|null $produced_at
 * @property CarbonImmutable $fetched_at
 */
#[Fillable(['site_id', 'adm4', 'successful', 'produced_at', 'fetched_at'])]
class WeatherFetch extends Model
{
    /** @use HasFactory<WeatherFetchFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'successful' => 'boolean',
            'produced_at' => 'immutable_datetime',
            'fetched_at' => 'immutable_datetime',
        ];
    }
}
