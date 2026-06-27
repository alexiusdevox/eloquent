<?php

namespace Tests\Unit;

use App\Support\CarbonIntensity;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CarbonIntensityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_returns_empty_without_token(): void
    {
        config(['services.electricitymaps.token' => null]);
        Http::fake();

        $this->assertSame([], (new CarbonIntensity())->forCountries(['DE']));
        Http::assertNothingSent();
    }

    public function test_maps_only_countries_with_live_data(): void
    {
        config(['services.electricitymaps.token' => 'tok']);
        Http::fake([
            '*zone=DE*' => Http::response(['carbonIntensity' => 370]),
            '*zone=IT*' => Http::response(['message' => 'No data']), // niente dato per IT
        ]);

        $this->assertSame(['DE' => 370.0], (new CarbonIntensity())->forCountries(['DE', 'IT']));
    }

    public function test_connection_failures_yield_empty_not_exception(): void
    {
        config(['services.electricitymaps.token' => 'tok']);
        Http::fake(fn () => throw new \Illuminate\Http\Client\ConnectionException('timeout'));

        // Http::pool cattura i fallimenti come oggetti: niente eccezione fuori, mappa vuota.
        $this->assertSame([], (new CarbonIntensity())->forCountries(['DE', 'FR', 'IT']));
    }

    public function test_result_is_cached_per_requested_set(): void
    {
        config(['services.electricitymaps.token' => 'tok']);
        Http::fake(['*' => Http::response(['carbonIntensity' => 50])]);

        $svc = new CarbonIntensity();
        $svc->forCountries(['DE']);
        $this->assertSame(['DE' => 50.0], $svc->forCountries(['DE'])); // seconda volta dalla cache
        Http::assertSentCount(1);
    }

    public function test_single_country_does_not_poison_multi_country_cache(): void
    {
        config(['services.electricitymaps.token' => 'tok']);
        Http::fake([
            '*zone=IT*' => Http::response(['carbonIntensity' => 400]),
            '*zone=FR*' => Http::response(['carbonIntensity' => 60]),
        ]);

        $svc = new CarbonIntensity();
        $svc->forCountries(['IT']);                       // chiave diversa
        $both = $svc->forCountries(['IT', 'FR']);         // non deve ereditare solo IT

        $this->assertSame(['FR' => 60.0, 'IT' => 400.0], $both);
    }
}
