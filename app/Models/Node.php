<?php

namespace App\Models;

use Database\Factories\NodeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'provider',
    'country_code',
    'latitude',
    'longitude',
    'power_watts',
    'carbon_intensity',
    'is_active',
])]
class Node extends Model
{
    /** @use HasFactory<NodeFactory> */
    use HasFactory;

    /**
     * I 27 stati membri UE (ISO 3166-1 alpha-2).
     * Fonte di verità per la data residency: useremo questa lista
     * per validare/certificare che un nodo risieda nell'Unione.
     */
    public const EU_COUNTRIES = [
        'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR',
        'DE', 'GR', 'HU', 'IE', 'IT', 'LV', 'LT', 'LU', 'MT', 'NL',
        'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE',
    ];

    public function readings(): HasMany
    {
        return $this->hasMany(Reading::class);
    }

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'power_watts' => 'integer',
            'carbon_intensity' => 'float',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Il nodo è conforme alla sovranità dei dati UE?
     * Accessor di sola lettura: $node->is_eu_compliant
     */
    protected function isEuCompliant(): Attribute
    {
        return Attribute::get(
            fn (): bool => in_array($this->country_code, self::EU_COUNTRIES, true),
        );
    }

    /** Bandiera emoji del paese (regional indicators): $node->flag */
    protected function flag(): Attribute
    {
        return Attribute::get(fn (): string => preg_replace_callback(
            '/[A-Z]/',
            fn ($m) => mb_chr(127397 + mb_ord($m[0])),
            strtoupper((string) $this->country_code),
        ));
    }

    /** Colore blu→rosso per l'intensità (eco della heatmap): $node->intensity_color */
    protected function intensityColor(): Attribute
    {
        return Attribute::get(function (): string {
            $v = $this->carbon_intensity;
            if ($v === null) {
                return '#cbd5e1';
            }
            $t = max(0, min(1, $v / 700));
            $l = fn ($a, $b) => (int) round($a + ($b - $a) * $t);

            return "rgb({$l(37,220)},{$l(99,38)},{$l(235,38)})";
        });
    }

    /**
     * Emissioni stimate in grammi di CO2 all'ora.
     *   gCO2/h = (Watt / 1000) * (gCO2/kWh)
     * Valore derivato, non salvato a DB: $node->co2_per_hour
     *
     * Usa carbon_intensity: il controller può sovrascriverlo in memoria col valore
     * live (vedi App\Support\CarbonIntensity), così qui l'accessor resta senza I/O.
     */
    protected function co2PerHour(): Attribute
    {
        return Attribute::get(
            fn (): ?float => $this->power_watts && $this->carbon_intensity
                ? round(($this->power_watts / 1000) * $this->carbon_intensity, 2)
                : null,
        );
    }
}
