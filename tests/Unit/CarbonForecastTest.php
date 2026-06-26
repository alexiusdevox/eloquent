<?php

namespace Tests\Unit;

use App\Support\CarbonForecast;
use PHPUnit\Framework\TestCase;

class CarbonForecastTest extends TestCase
{
    public function test_trova_la_finestra_piu_verde_e_il_risparmio(): void
    {
        // Base 100, si parte alle 19:00 (picco serale, moltiplicatore 1.25 → 125 ora).
        $f = CarbonForecast::next24h(100, 19);

        $this->assertSame(125.0, $f['now']);          // ora = picco
        $this->assertSame(75.0, $f['best']['intensity']); // minimo curva (notte, 0.75)
        $this->assertSame(40, $f['savingPct']);        // (125-75)/125 = 40%
        $this->assertGreaterThan(0, $f['best']['in']); // conviene aspettare
    }

    public function test_se_ora_e_gia_il_minimo_consiglia_adesso(): void
    {
        // Si parte alle 04:00, già nella finestra più verde.
        $f = CarbonForecast::next24h(100, 4);

        $this->assertSame(0, $f['best']['in']);  // adesso
        $this->assertSame(0, $f['savingPct']);   // nessun risparmio aspettando
    }
}
