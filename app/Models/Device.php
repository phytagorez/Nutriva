<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\DeviceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $site_id
 * @property string $code
 * @property string $name
 * @property CarbonImmutable|null $last_seen_at
 * @property string|null $reported_mode
 */
#[Fillable(['site_id', 'code', 'name', 'last_seen_at', 'reported_mode'])]
class Device extends Model
{
    /** @use HasFactory<DeviceFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'last_seen_at' => 'immutable_datetime',
        ];
    }
}
