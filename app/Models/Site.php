<?php

namespace App\Models;

use Database\Factories\SiteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $timezone
 * @property string|null $adm4
 */
#[Fillable(['name', 'timezone', 'adm4'])]
class Site extends Model
{
    /** @use HasFactory<SiteFactory> */
    use HasFactory;
}
