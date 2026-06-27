<?php

namespace Tests\Unit;

use App\Support\CarbonForecastLive;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CarbonForecastLiveTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Carbon::setTestNow(Carbon::parse('2026-06-27 10:00', config('app.timezone', 'UTC')));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_shapes_real_forecast(): void
    {
        config(['services.electricitymaps.token' => 'tok']);
        $fc = [];
        for ($i = 0; $i < 24; $i++) {
            $fc[] = [
                'carbonIntensity' => 200 - $i, // decresce → minimo all'ultima ora
                'datetime' => now()->copy()->addHours($i)->utc()->toIso8601ZuluString(),
            ];
        }
        Http::fake(['*carbon-intensity/forecast*' => Http::response(['forecast' => $fc])]);

        $r = (new CarbonForecastLive())->next24h('IT', 300.0);

        $this->assertTrue($r['live']);
        $this->assertCount(24, $r['hours']);
        $this->assertSame(200.0, $r['now']);
        $this->assertSame(177.0, $r['best']['intensity']); // 200-23
        $this->assertSame(23, $r['best']['in']);
    }

    public function test_falls_back_to_typical_curve_without_token(): void
    {
        config(['services.electricitymaps.token' => null]);
        Http::fake();

        $r = (new CarbonForecastLive())->next24h('IT', 300.0);

        $this->assertFalse($r['live']);
        $this->assertCount(24, $r['hours']);
        Http::assertNothingSent();
    }

    public function test_falls_back_on_api_failure(): void
    {
        config(['services.electricitymaps.token' => 'tok']);
        Http::fake(fn () => throw new \Illuminate\Http\Client\ConnectionException('down'));

        $r = (new CarbonForecastLive())->next24h('IT', 300.0);

        $this->assertFalse($r['live']);
    }
}
