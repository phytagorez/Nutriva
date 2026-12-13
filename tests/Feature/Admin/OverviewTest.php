<?php

use App\Models\ActuatorEvent;
use App\Models\Alert;
use App\Models\Device;
use App\Models\Site;
use App\Models\Telemetry;
use App\Models\User;
use App\Models\WeatherFetch;
use App\Models\WeatherForecast;
use App\Queries\GetDashboardOverview;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-12-13 12:30:00', 'UTC'));
});

test('overview has honest empty states without demo records', function () {
    $this->actingAs(User::factory()->create())->get(route('dashboard'))
        ->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/Overview')
        ->where('overview.site', null)
        ->where('overview.device', null)
        ->has('overview.sensors', 3)
        ->where('overview.sensors.0.value', null)
        ->where('overview.sensors.0.quality', 'missing')
        ->where('overview.trend.points', [])
        ->where('overview.alerts.activeCount', 0)
        ->where('overview.weather', null)
        );
    $this->assertDatabaseCount('sites', 0);
    $this->assertDatabaseCount('telemetry', 0);
});

test('overview rejects unrecognized graph filters', function (array $query) {
    $this->actingAs(User::factory()->create())->getJson(route('dashboard', $query))->assertUnprocessable();
})->with([
    [['metric' => 'password']], [['range' => '30d']], [['range' => '']],
]);

test('zero sensor values are kept and temperature remains optional', function () {
    $site = Site::factory()->create();
    $device = Device::factory()->create(['site_id' => $site->id, 'last_seen_at' => now(), 'reported_mode' => 'auto']);
    Telemetry::factory()->create(['device_id' => $device->id, 'ph' => 0, 'tds_ppm' => 0, 'water_level_percent' => 0, 'actuators' => ['circulation' => 'off']]);
    $data = app(GetDashboardOverview::class)();
    expect($data['device']['online'])->toBeTrue()
        ->and($data['sensors'])->toHaveCount(3)
        ->and($data['sensors'][0]['value'])->toBe(0.0)
        ->and($data['sensors'][1]['value'])->toBe(0.0)
        ->and($data['sensors'][2]['value'])->toBe(0.0)
        ->and($data['sensors'][0]['quality'])->toBe('valid')
        ->and($data['actuators'][0]['state'])->toBe('off')
        ->and($data['actuators'][1]['state'])->toBe('unknown');
});

test('connection expires only after thirty seconds', function (int $seconds, bool $online) {
    $device = Device::factory()->create(['last_seen_at' => now()->subSeconds($seconds)]);
    Telemetry::factory()->create(['device_id' => $device->id, 'measured_at' => now()->subSeconds($seconds)]);
    $data = app(GetDashboardOverview::class)();
    expect($data['device']['online'])->toBe($online)
        ->and($data['sensors'][0]['quality'])->toBe($online ? 'valid' : 'stale')
        ->and($data['sensors'][0]['value'])->toBe(6.2);
})->with([[30, true], [31, false]]);

test('invalid and out of range sensor values are never presented as valid', function (string $quality, float $ph) {
    $device = Device::factory()->create(['last_seen_at' => now()]);
    Telemetry::factory()->create(['device_id' => $device->id, 'quality' => $quality, 'ph' => $ph]);
    $data = app(GetDashboardOverview::class)();
    expect($data['sensors'][0]['quality'])->toBe('invalid')
        ->and($data['sensors'][0]['value'])->toBeNull();
})->with([['invalid', 6.2], ['valid', 20.0]]);

test('future readings are invalid and late telemetry does not replace a newer measurement', function () {
    $device = Device::factory()->create(['last_seen_at' => now()]);
    Telemetry::factory()->create(['device_id' => $device->id, 'ph' => 6.1, 'measured_at' => now()->subSeconds(10)]);
    Telemetry::factory()->create(['device_id' => $device->id, 'ph' => 8.1, 'measured_at' => now()->subHour(), 'received_at' => now()]);
    expect(app(GetDashboardOverview::class)()['sensors'][0]['value'])->toBe(6.1);
    Telemetry::factory()->create(['device_id' => $device->id, 'measured_at' => now()->addMinute()]);
    expect(app(GetDashboardOverview::class)()['sensors'][0]['quality'])->toBe('invalid');
});

test('history uses separate metrics and keeps missing or invalid buckets as gaps', function () {
    $device = Device::factory()->create(['last_seen_at' => now()]);
    Telemetry::factory()->create(['device_id' => $device->id, 'measured_at' => now()->subHours(3), 'tds_ppm' => 820]);
    Telemetry::factory()->create(['device_id' => $device->id, 'measured_at' => now()->subHour(), 'quality' => 'invalid', 'tds_ppm' => 990]);
    $trend = app(GetDashboardOverview::class)('24h', 'tds')['trend'];
    expect($trend['unit'])->toBe('ppm')
        ->and($trend['points'])->toHaveCount(25)
        ->and(collect($trend['points'])->whereNotNull('value')->pluck('value')->all())->toBe([820.0]);
    $this->assertLessThanOrEqual(29, count(app(GetDashboardOverview::class)('7d', 'ph')['trend']['points']));
});

test('overview isolates the selected site and bounds activity and alert lists', function () {
    $site = Site::factory()->create();
    $device = Device::factory()->create(['site_id' => $site->id]);
    $otherSite = Site::factory()->create();
    $otherDevice = Device::factory()->create(['site_id' => $otherSite->id]);
    Telemetry::factory()->create(['device_id' => $otherDevice->id, 'ph' => 9.9]);
    Alert::factory()->count(6)->create(['site_id' => $site->id]);
    Alert::factory()->create(['site_id' => $otherSite->id, 'message' => 'Other site alert']);
    Alert::factory()->create(['site_id' => $site->id, 'resolved_at' => now()]);
    ActuatorEvent::factory()->count(7)->create(['device_id' => $device->id]);
    $data = app(GetDashboardOverview::class)();
    expect($data['sensors'][0]['value'])->toBeNull()
        ->and($data['alerts']['activeCount'])->toBe(6)
        ->and($data['alerts']['items'])->toHaveCount(4)
        ->and($data['activity'])->toHaveCount(5);
});

test('weather does not expose expired slots or invent forecasts', function () {
    $site = Site::factory()->create(['adm4' => '35.09.01.2001']);
    $fetch = WeatherFetch::factory()->create(['site_id' => $site->id]);
    WeatherForecast::factory()->create(['weather_fetch_id' => $fetch->id, 'starts_at' => now()->subHours(6), 'ends_at' => now()->subHours(3)]);
    expect(app(GetDashboardOverview::class)()['weather'])->toBeNull();
    WeatherForecast::factory()->create(['weather_fetch_id' => $fetch->id, 'starts_at' => now()->addHour(), 'ends_at' => now()->addHours(4)]);
    expect(app(GetDashboardOverview::class)()['weather']['upcoming'])->toBeTrue();
});

test('weather retains valid cached data and marks failed synchronization and old production', function () {
    $site = Site::factory()->create(['adm4' => '35.09.01.2001']);
    $fetch = WeatherFetch::factory()->create(['site_id' => $site->id, 'produced_at' => now()->subHours(25), 'fetched_at' => now()->subHour()]);
    WeatherForecast::factory()->create(['weather_fetch_id' => $fetch->id]);
    WeatherFetch::factory()->create(['site_id' => $site->id, 'successful' => false, 'fetched_at' => now()]);
    $weather = app(GetDashboardOverview::class)()['weather'];
    expect($weather['stale'])->toBeTrue()->and($weather['syncFailed'])->toBeTrue()
        ->and($weather['temperature'])->toBe(28.0);
});

test('TDS trend does not compare different EC to ppm factors', function () {
    $device = Device::factory()->create(['last_seen_at' => now()]);
    Telemetry::factory()->create(['device_id' => $device->id, 'measured_at' => now()->subHours(2), 'tds_factor' => 0.7, 'tds_ppm' => 1120]);
    Telemetry::factory()->create(['device_id' => $device->id, 'tds_factor' => 0.5, 'tds_ppm' => 800]);
    $overview = app(GetDashboardOverview::class)('24h', 'tds');
    expect($overview['sensors'][1]['tdsFactor'])->toBe(0.5)
        ->and(collect($overview['trend']['points'])->whereNotNull('value')->pluck('value')->all())->toBe([800.0]);
});

test('weather cached for a previous location is not presented for a new ADM4', function () {
    $site = Site::factory()->create(['adm4' => '35.09.01.2002']);
    $fetch = WeatherFetch::factory()->create(['site_id' => $site->id, 'adm4' => '35.09.01.2001']);
    WeatherForecast::factory()->create(['weather_fetch_id' => $fetch->id]);
    expect(app(GetDashboardOverview::class)()['weather'])->toBeNull();
});

test('optional temperature keeps the correct unit', function () {
    $device = Device::factory()->create(['last_seen_at' => now()]);
    Telemetry::factory()->create(['device_id' => $device->id, 'water_temperature_c' => 24.5]);
    $sensor = app(GetDashboardOverview::class)()['sensors'][3];

    expect($sensor['value'])->toBe(24.5)->and($sensor['unit'])->toBe("\u{00B0}C");
});
