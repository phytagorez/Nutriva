<?php

namespace App\Queries;

use App\Models\ActuatorEvent;
use App\Models\Alert;
use App\Models\Device;
use App\Models\Site;
use App\Models\Telemetry;
use App\Models\WeatherFetch;
use App\Models\WeatherForecast;
use Carbon\CarbonImmutable;

class GetDashboardOverview
{
    private const METRICS = [
        'ph' => ['column' => 'ph', 'label' => 'pH', 'unit' => 'pH', 'min' => 0, 'max' => 14],
        'tds' => ['column' => 'tds_ppm', 'label' => 'TDS', 'unit' => 'ppm', 'min' => 0, 'max' => 10000],
        'level' => ['column' => 'water_level_percent', 'label' => 'Level air', 'unit' => '%', 'min' => 0, 'max' => 100],
        'temperature' => ['column' => 'water_temperature_c', 'label' => 'Suhu air', 'unit' => '°C', 'min' => -5, 'max' => 80],
    ];

    /** @return array<string, mixed> */
    public function __invoke(string $range = '24h', string $metric = 'ph'): array
    {
        $now = CarbonImmutable::now('UTC');
        $site = Site::query()->oldest('id')->first();
        $device = $site ? Device::query()->where('site_id', $site->id)->oldest('id')->first() : null;
        $reading = $device ? Telemetry::query()->where('device_id', $device->id)->orderByDesc('measured_at')->orderByDesc('id')->first() : null;
        $online = $device?->last_seen_at?->betweenIncluded($now->subSeconds(30), $now) ?? false;
        $age = $reading ? max(0, (int) $reading->measured_at->diffInSeconds($now)) : null;
        $quality = match (true) {
            $reading === null => 'missing',
            $reading->quality !== 'valid', $reading->measured_at->isAfter($now) => 'invalid',
            ! $online, $age > 30 => 'stale',
            default => 'valid',
        };
        $sensors = [];
        foreach (self::METRICS as $key => $spec) {
            $value = $reading?->getAttribute($spec['column']);
            if ($key === 'temperature' && $value === null) {
                continue;
            }
            $sensorQuality = $value === null ? 'missing' : $quality;
            if ($value !== null && ($value < $spec['min'] || $value > $spec['max'])) {
                $sensorQuality = 'invalid';
            }
            $sensors[] = [
                'key' => $key, 'label' => $spec['label'], 'unit' => $spec['unit'],
                'value' => $sensorQuality === 'invalid' ? null : $value,
                'quality' => $sensorQuality, 'measuredAt' => $reading?->measured_at->toIso8601String(),
                'ageSeconds' => $age,
                'tdsFactor' => $key === 'tds' ? $reading?->tds_factor : null,
            ];
        }
        $actuators = [];
        foreach (['circulation' => 'Sirkulasi', 'refill' => 'Pengisian', 'dosing_a' => 'Dosing A', 'dosing_b' => 'Dosing B'] as $key => $label) {
            $state = $reading?->actuators[$key] ?? null;
            $actuators[] = ['key' => $key, 'label' => $label, 'state' => in_array($state, ['on', 'off'], true) ? $state : 'unknown'];
        }
        $activeAlerts = Alert::query()->where('site_id', $site?->id)->whereNull('resolved_at');
        $alerts = (clone $activeAlerts)->orderByRaw("CASE WHEN severity = 'critical' THEN 0 ELSE 1 END")->orderByDesc('occurred_at')->limit(4)->get();
        $events = $device ? ActuatorEvent::query()->where('device_id', $device->id)->orderByDesc('occurred_at')->limit(5)->get() : collect();

        return [
            'generatedAt' => $now->toIso8601String(),
            'site' => $site ? ['name' => $site->name, 'timezone' => $site->timezone, 'hasLocation' => filled($site->adm4)] : null,
            'device' => $device ? [
                'id' => $device->id, 'name' => $device->name, 'code' => $device->code,
                'online' => $online, 'lastSeenAt' => $device->last_seen_at?->toIso8601String(),
                'mode' => in_array($device->reported_mode, ['auto', 'manual'], true) ? $device->reported_mode : null,
                'measuredAt' => $reading?->measured_at->toIso8601String(),
                'receivedAt' => $reading?->received_at->toIso8601String(),
            ] : null,
            'sensors' => $sensors,
            'actuators' => $actuators,
            'trend' => ['range' => $range, 'metric' => $metric, 'unit' => self::METRICS[$metric]['unit'], 'points' => $this->trend($device, $range, $metric, $now, $reading?->tds_factor)],
            'alerts' => ['activeCount' => (clone $activeAlerts)->count(), 'items' => $alerts->map(fn (Alert $alert) => [
                'id' => $alert->id, 'message' => $alert->message, 'severity' => $alert->severity,
                'occurredAt' => $alert->occurred_at->toIso8601String(),
            ])->all()],
            'activity' => $events->map(fn (ActuatorEvent $event) => [
                'id' => $event->id, 'actuator' => $event->actuator, 'state' => $event->state,
                'source' => $event->source, 'occurredAt' => $event->occurred_at->toIso8601String(),
            ])->all(),
            'weather' => $this->weather($site, $now),
        ];
    }

    /** @return list<array{timestamp: int, value: float|null}> */
    private function trend(?Device $device, string $range, string $metric, CarbonImmutable $now, ?float $tdsFactor): array
    {
        if (! $device) {
            return [];
        }
        $seconds = $range === '7d' ? 21600 : 3600;
        $start = $range === '7d' ? $now->subDays(7) : $now->subDay();
        $column = self::METRICS[$metric]['column'];
        $min = self::METRICS[$metric]['min'];
        $max = self::METRICS[$metric]['max'];
        $driver = (new Telemetry)->getConnection()->getDriverName();
        $bucket = match ($driver) {
            'mysql', 'mariadb' => "FLOOR(UNIX_TIMESTAMP(measured_at) / {$seconds})",
            'pgsql' => "FLOOR(EXTRACT(EPOCH FROM measured_at) / {$seconds})",
            default => "CAST(CAST(strftime('%s', measured_at) AS INTEGER) / {$seconds} AS INTEGER)",
        };
        $valid = "quality = 'valid' AND {$column} BETWEEN {$min} AND {$max}";
        $rows = Telemetry::query()->where('device_id', $device->id)
            ->whereBetween('measured_at', [$start, $now])
            ->when($metric === 'tds', fn ($query) => $query->where('tds_factor', $tdsFactor))
            ->selectRaw("{$bucket} AS bucket, CASE WHEN SUM(CASE WHEN {$valid} THEN 0 ELSE 1 END) = 0 THEN AVG({$column}) ELSE NULL END AS value")
            ->groupByRaw($bucket)->orderBy('bucket')->toBase()->get()->keyBy('bucket');
        if ($rows->isEmpty()) {
            return [];
        }
        $points = [];
        for ($bin = intdiv($start->getTimestamp(), $seconds); $bin <= intdiv($now->getTimestamp(), $seconds); $bin++) {
            $row = $rows->get($bin);
            $points[] = ['timestamp' => $bin * $seconds * 1000, 'value' => $row?->value !== null ? round((float) $row->value, 2) : null];
        }

        return $points;
    }

    /** @return array<string, mixed>|null */
    private function weather(?Site $site, CarbonImmutable $now): ?array
    {
        if (! $site || blank($site->adm4)) {
            return null;
        }
        $latestFetch = WeatherFetch::query()->where('site_id', $site->id)->where('adm4', $site->adm4)->orderByDesc('fetched_at')->first();
        $fetch = WeatherFetch::query()->where('site_id', $site->id)->where('adm4', $site->adm4)->where('successful', true)->orderByDesc('produced_at')->first();
        if (! $fetch) {
            return null;
        }
        $forecast = WeatherForecast::query()->where('weather_fetch_id', $fetch->id)->where('ends_at', '>', $now)->orderBy('starts_at')->first();
        if (! $forecast) {
            return null;
        }

        return [
            'condition' => $forecast->condition, 'temperature' => $forecast->temperature_c,
            'humidity' => $forecast->humidity_percent, 'windSpeed' => $forecast->wind_speed_kmh,
            'startsAt' => $forecast->starts_at->toIso8601String(), 'endsAt' => $forecast->ends_at->toIso8601String(),
            'producedAt' => $fetch->produced_at?->toIso8601String(), 'fetchedAt' => $fetch->fetched_at->toIso8601String(),
            'stale' => ! $fetch->produced_at || $fetch->produced_at->isBefore($now->subDay()),
            'syncFailed' => $latestFetch && ! $latestFetch->successful,
            'upcoming' => $forecast->starts_at->isAfter($now),
        ];
    }
}
