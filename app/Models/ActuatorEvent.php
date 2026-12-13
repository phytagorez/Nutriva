<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ActuatorEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $device_id
 * @property string $actuator
 * @property string $state
 * @property string $source
 * @property CarbonImmutable $occurred_at
 */
#[Fillable(['device_id', 'actuator', 'state', 'source', 'occurred_at'])]
class ActuatorEvent extends Model
{
    /** @use HasFactory<ActuatorEventFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'immutable_datetime',
        ];
    }
}
