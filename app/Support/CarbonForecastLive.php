<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CarbonForecastLive
{
    /**
     * Forecast 24h REALE (Electricity Maps) per una zona, nello stesso formato di
     * CarbonForecast::next24h ma con in più 'live' => true.
     *
     * Cache 1h (il forecast si aggiorna a quel ritmo). Se l'API non risponde o la
     * zona non è coperta, ricade sulla curva tipica euristica ('live' => false):
     * la pagina non resta mai senza dati.
     *
     * @return array{hours:list<array{hour:int,label:string,intensity:float,in:int}>, now:float, best:array{hour:int,label:string,intensity:float,in:int}, savingPct:int, live:bool}
     */
    public function next24h(string $zone, ?float $fallbackBase): array
    {
        $live = $this->fetch($zone);
        if ($live !== null) {
            return $live;
        }

        // Fallback: curva giornaliera tipica a partire dal valore base del nodo.
        return CarbonForecast::next24h($fallbackBase ?? 0, now()->hour) + ['live' => false];
    }

    private function fetch(string $zone): ?array
    {
        $token = config('services.electricitymaps.token');
        if (! $token) {
            return null;
        }

        return Cache::remember("co2fc:{$zone}", now()->addHour(), function () use ($zone, $token) {
            try {
                $res = Http::connectTimeout(3)->timeout(5)
                    ->withHeaders(['auth-token' => $token])
                    ->get('https://api.electricitymap.org/v3/carbon-intensity/forecast', ['zone' => $zone]);

                $forecast = $res->json('forecast');

                return is_array($forecast) ? $this->shape($forecast) : null;
            } catch (\Throwable) {
                return null;
            }
        });
    }

    /**
     * Trasforma l'array grezzo del forecast nel formato di CarbonForecast::next24h:
     * tiene le prossime 24 ore da adesso, trova la finestra più verde più vicina.
     */
    private function shape(array $forecast): ?array
    {
        $tz = config('app.timezone', 'UTC');
        $fromHour = now()->startOfHour();
        $hours = [];

        foreach ($forecast as $e) {
            if (! isset($e['carbonIntensity'], $e['datetime']) || ! is_numeric($e['carbonIntensity'])) {
                continue;
            }
            $t = Carbon::parse($e['datetime'])->setTimezone($tz);
            if ($t->lt($fromHour)) {
                continue; // scarta le ore già passate
            }
            $hours[] = [
                'hour' => (int) $t->format('G'),
                'label' => $t->format('H:00'),
                'intensity' => round((float) $e['carbonIntensity'], 1),
                'in' => count($hours),
            ];
            if (count($hours) >= 24) {
                break;
            }
        }

        if ($hours === []) {
            return null; // nessun dato futuro → fallback
        }

        // Finestra più verde più VICINA: '<' stretto → tiene la prima a parità.
        $best = $hours[0];
        foreach ($hours as $row) {
            if ($row['intensity'] < $best['intensity']) {
                $best = $row;
            }
        }

        $now = $hours[0]['intensity'];
        $savingPct = $now > 0 ? (int) round(($now - $best['intensity']) / $now * 100) : 0;

        return ['hours' => $hours, 'now' => $now, 'best' => $best, 'savingPct' => $savingPct, 'live' => true];
    }
}
