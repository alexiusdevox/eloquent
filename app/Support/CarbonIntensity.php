<?php

namespace App\Support;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CarbonIntensity
{
    /**
     * Intensità di carbonio live (gCO2/kWh) per i paesi richiesti, via Electricity Maps v3.
     *
     * Tutte le zone in PARALLELO (Http::pool): il cold load costa una sola finestra
     * di timeout invece di N. Risultato in UNA entry di cache (chiave per insieme
     * richiesto, così la pagina nodo non sporca quella della dashboard).
     *
     * @param  list<string>  $countryCodes
     * @return array<string, float>
     */
    public function forCountries(array $countryCodes): array
    {
        $token = config('services.electricitymaps.token');
        if (! $token || $countryCodes === []) {
            return [];
        }

        $codes = array_values(array_unique($countryCodes));
        sort($codes);
        $key = 'co2:'.md5(implode(',', $codes));

        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $cached;
        }

        $responses = Http::pool(fn (Pool $pool) => array_map(
            fn (string $cc) => $pool->as($cc)
                ->connectTimeout(3)->timeout(4)
                ->withHeaders(['auth-token' => $token])
                ->get('https://api.electricitymap.org/v3/carbon-intensity/latest', ['zone' => $cc]),
            $codes,
        ));

        $out = [];
        foreach ($codes as $cc) {
            $res = $responses[$cc] ?? null;
            if ($res instanceof Response) {
                $value = $res->json('carbonIntensity');
                if (is_numeric($value)) {
                    $out[$cc] = round((float) $value, 1);
                }
            }
        }

        // Auto-cura: completo → cache 30 min; parziale/vuoto → 2 min, così un fetch
        // sfortunato non lascia paesi a "—" per mezz'ora.
        $complete = count($out) === count($codes);
        Cache::put($key, $out, now()->addMinutes($complete ? 30 : 2));

        return $out;
    }
}
