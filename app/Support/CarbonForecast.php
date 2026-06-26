<?php

namespace App\Support;

class CarbonForecast
{
    /**
     * ponytail: curva giornaliera TIPICA dell'intensità di rete (moltiplicatori
     * orari, indice = ora 0–23). Euristica — notte verde, picco serale.
     * Upgrade path: sostituire con un forecast reale (Electricity Maps, a pagamento)
     * lasciando invariata la firma di next24h().
     */
    private const DAILY = [
        0.85, 0.80, 0.77, 0.75, 0.75, 0.78, 0.85, 0.95, // 00–07
        1.00, 1.00, 0.95, 0.90, 0.88, 0.88, 0.90, 0.95, // 08–15
        1.05, 1.15, 1.22, 1.25, 1.20, 1.10, 1.00, 0.92, // 16–23
    ];

    /**
     * Proiezione delle prossime 24 ore a partire da $startHour.
     *
     * @return array{
     *   hours: list<array{hour:int,label:string,intensity:float,in:int}>,
     *   now: float,
     *   best: array{hour:int,label:string,intensity:float,in:int},
     *   savingPct: int
     * }
     */
    public static function next24h(float $baseIntensity, int $startHour): array
    {
        $hours = [];
        for ($i = 0; $i < 24; $i++) {
            $h = ($startHour + $i) % 24;
            $hours[] = [
                'hour' => $h,
                'label' => sprintf('%02d:00', $h),
                'intensity' => round($baseIntensity * self::DAILY[$h], 1),
                'in' => $i, // fra quante ore
            ];
        }

        // La finestra più verde più VICINA: scansione con '<' stretto → tiene la prima.
        $best = $hours[0];
        foreach ($hours as $row) {
            if ($row['intensity'] < $best['intensity']) {
                $best = $row;
            }
        }

        $now = $hours[0]['intensity'];
        $savingPct = $now > 0 ? (int) round(($now - $best['intensity']) / $now * 100) : 0;

        return ['hours' => $hours, 'now' => $now, 'best' => $best, 'savingPct' => $savingPct];
    }
}
