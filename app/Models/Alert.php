<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\AlertFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $site_id
 * @property int|null $device_id
 * @property string $type
 * @property string $severity
 * @property string $message
 * @property CarbonImmutable $occurred_at
 * @property CarbonImmutable|null $resolved_at
 */
#[Fillable(['site_id', 'device_id', 'type', 'severity', 'message', 'occurred_at', 'resolved_at'])]
class Alert extends Model
{
    /** @use HasFactory<AlertFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'immutable_datetime',
            'resolved_at' => 'immutable_datetime',
        ];
    }
}
