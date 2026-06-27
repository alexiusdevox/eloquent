@extends('layouts.app')

@section('title', 'EloquEnt — Nodi')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    @include('partials._glass')
    <style>
        #map { height: 460px; margin-bottom: 2.5rem; border-radius: var(--radius);
            border: 1px solid rgba(255,255,255,.6); box-shadow: 0 12px 30px rgba(20,60,90,.16); }
        .node-dot { filter: drop-shadow(0 2px 6px rgba(20,60,90,.4)); }

        /* === Legenda CO₂: barra a gradiente, liquid glass === */
        .co2-legend {
            background: linear-gradient(135deg, rgba(255,255,255,.55), rgba(255,255,255,.22));
            backdrop-filter: blur(16px) saturate(1.8); -webkit-backdrop-filter: blur(16px) saturate(1.8);
            border: 1px solid rgba(255,255,255,.7); border-radius: 14px;
            padding: .6rem .75rem; font-family: var(--font-sans); color: var(--ink);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 10px 26px rgba(20,60,90,.2);
        }
        .co2-legend-t { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em;
            color: var(--g-700); margin-bottom: .45rem; display: flex; gap: .4rem; align-items: baseline; }
        .co2-legend-t span { font-weight: 600; color: var(--muted); letter-spacing: 0; text-transform: none; }
        .co2-legend-bar { height: 11px; width: 168px; border-radius: 6px;
            background: linear-gradient(90deg, rgb(37,99,235), rgb(128,68,136), rgb(220,38,38));
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.55), inset 0 1px 2px rgba(0,0,0,.12); }
        .co2-legend-scale { display: flex; justify-content: space-between; font-size: .66rem;
            color: var(--muted); margin-top: .28rem; font-variant-numeric: tabular-nums; }

        /* === Popup & tooltip: liquid glass === */
        .leaflet-popup-content-wrapper, .co2-tip {
            background: linear-gradient(135deg, rgba(255,255,255,.62), rgba(255,255,255,.32));
            backdrop-filter: blur(18px) saturate(1.8); -webkit-backdrop-filter: blur(18px) saturate(1.8);
            border: 1px solid rgba(255,255,255,.8); color: var(--ink);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.95), 0 14px 36px rgba(20,60,90,.26); }
        .leaflet-popup-content-wrapper { border-radius: 16px; }
        .leaflet-popup-tip { background: rgba(255,255,255,.5); backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,.6); }
        .leaflet-popup-content { margin: .9rem 1.05rem; font-family: var(--font-sans); line-height: 1.4; }
        .co2-pop-h { display: flex; align-items: center; gap: .5rem; font-family: var(--font-display);
            font-weight: 700; color: var(--g-700); font-size: 1.04rem; margin-bottom: .55rem; }
        .co2-pop-h .dot { width: 12px; height: 12px; border-radius: 50%; flex: none;
            box-shadow: 0 0 0 2px #fff, 0 0 7px rgba(0,0,0,.25); }
        .co2-pop-row { display: flex; justify-content: space-between; gap: 1.6rem; font-size: .86rem;
            color: var(--muted); padding: .17rem 0; }
        .co2-pop-row b { color: var(--ink); font-variant-numeric: tabular-nums; font-weight: 700; }
        .co2-pop-badge { margin-top: .55rem; font-size: .72rem; font-weight: 700; border-radius: 999px;
            padding: .2rem .6rem; display: inline-block; }
        .co2-pop-badge.eu { color: var(--g-700); background: #d6ffe8; box-shadow: inset 0 0 0 1px #aef0c6; }
        .co2-pop-badge.non-eu { color: var(--danger); background: var(--danger-bg); box-shadow: inset 0 0 0 1px #f3c4be; }
        .co2-tip { border-radius: 9px !important; padding: .4rem .6rem; font-size: .8rem; line-height: 1.35; }
        .co2-tip::before { display: none; } /* niente freccetta opaca sul tooltip glass */
        .co2-tip b { color: var(--g-700); }

    </style>
@endpush

@section('content')
    <div class="dash">
        <div>
            <h1>Nodi monitorati</h1>
            <span class="sub"><span class="pulse"></span> Impronta di carbonio &amp; sovranità dei dati UE</span>
        </div>
        <div class="dash-kpis">
            <div>
                <div class="n">{{ $nodes->count() }}</div>
                <div class="t">Nodi</div>
            </div>
            <div>
                <div class="n">{{ number_format($totalCo2PerHour, 0, ',', '.') }} g</div>
                <div class="t">CO₂ / ora</div>
            </div>
            <div>
                <div class="n">{{ $euCompliantCount }}/{{ $nodes->count() }}</div>
                <div class="t">Conformi UE</div>
            </div>
        </div>
    </div>

    <div id="map"></div>

    <div class="glass">
        <div class="glass-head">
            <h2>Nodi monitorati</h2>
            <span class="unit">CO₂ in gCO₂/h</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nome</th><th>Provider</th><th>Paese</th><th>CO₂/h</th>
                    <th>Data residency</th><th>Stato</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($nodes as $node)
                    <tr>
                        <td><a href="{{ route('nodes.show', $node) }}">{{ $node->name }}</a></td>
                        <td>{{ $node->provider ?? '—' }}</td>
                        <td><span class="flag">{{ $node->flag }}</span> {{ $node->country_code }}</td>
                        <td>
                            <span class="co2-dot" style="background: {{ $node->intensity_color }}"></span>
                            {{ $node->co2_per_hour !== null ? $node->co2_per_hour.' g' : '—' }}
                        </td>
                        <td>
                            <x-badge :tone="$node->is_eu_compliant ? 'eu' : 'non-eu'">
                                {{ $node->is_eu_compliant ? 'UE ✓' : 'Extra-UE ✗' }}
                            </x-badge>
                        </td>
                        <td>
                            <span class="status {{ $node->is_active ? 'on' : 'off' }}">
                                <span class="d"></span>{{ $node->is_active ? 'Attivo' : 'Spento' }}
                            </span>
                        </td>
                        <td><a href="{{ route('nodes.edit', $node) }}">Modifica</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Nessun nodo. Esegui <code>php artisan db:seed</code>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const nodes = @json($mapPoints);
        const euIntensity = @json($euIntensity);   // { 'IT': 405, ... } per ISO-2

        // ISO-3 (codici del GeoJSON) → ISO-2 (chiavi dell'intensità)
        const iso3to2 = { AUT:'AT',BEL:'BE',BGR:'BG',HRV:'HR',CYP:'CY',CZE:'CZ',DNK:'DK',EST:'EE',
            FIN:'FI',FRA:'FR',DEU:'DE',GRC:'GR',HUN:'HU',IRL:'IE',ITA:'IT',LVA:'LV',LTU:'LT',LUX:'LU',
            MLT:'MT',NLD:'NL',POL:'PL',PRT:'PT',ROU:'RO',SVK:'SK',SVN:'SI',ESP:'ES',SWE:'SE' };

        // Scala colore blu (pulito) → rosso (sporco). Dominio 0–700 gCO₂/kWh.
        const CO2_MAX = 700;
        function co2Color(v) {
            if (v == null) return '#cbd5e1';
            const t = Math.max(0, Math.min(1, v / CO2_MAX));
            const l = (a, b) => Math.round(a + (b - a) * t);
            return `rgb(${l(37,220)},${l(99,38)},${l(235,38)})`;
        }

        const map = L.map('map', { zoomControl: false }).setView([52, 12], 4);
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        // tile chiare e minimali (CartoDB Voyager senza etichette) — si sposano col vetro
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_nolabels/{z}/{x}/{y}{r}.png', {
            attribution: '© OpenStreetMap © CARTO', maxZoom: 19,
        }).addTo(map);

        // Paesi UE colorati per intensità di carbonio
        // ponytail: GeoJSON mondiale (~3MB Natural Earth 50m) da CDN e filtrato; se pesa, bundla un europe.geojson in /public
        map.createPane('eu').style.zIndex = 300;
        const EU = new Set(Object.keys(iso3to2));
        fetch('https://cdn.jsdelivr.net/gh/nvkelso/natural-earth-vector@master/geojson/ne_50m_admin_0_countries.geojson')
            .then(r => r.json())
            .then(geo => L.geoJSON(geo, {
                pane: 'eu',
                filter: f => EU.has(f.properties.ADM0_A3),
                style: f => ({
                    color: '#ffffff', weight: 1,
                    fillColor: co2Color(euIntensity[iso3to2[f.properties.ADM0_A3]] ?? null),
                    fillOpacity: .58,
                }),
                onEachFeature: (f, layer) => {
                    const v = euIntensity[iso3to2[f.properties.ADM0_A3]];
                    layer.bindTooltip(`<b>${f.properties.ADMIN}</b><br>${v != null ? v + ' gCO₂/kWh' : 'n/d'}`,
                        { sticky: true, className: 'co2-tip', direction: 'top' });
                    layer.on({
                        mouseover: e => e.target.setStyle({ weight: 2, fillOpacity: .75 }),
                        mouseout: e => e.target.setStyle({ weight: 1, fillOpacity: .58 }),
                    });
                },
            }).addTo(map))
            .catch(() => {});

        // Marker nodi: pallino colorato per l'intensità della rete locale
        nodes.forEach(n => {
            const color = co2Color(n.intensity ?? null);
            L.circleMarker([n.lat, n.lng], {
                radius: 8, color: '#fff', weight: 2.5,
                fillColor: color, fillOpacity: 1, className: 'node-dot',
            }).addTo(map).bindPopup(`
                <div class="co2-pop">
                    <div class="co2-pop-h"><span class="dot" style="background:${color}"></span>${n.name}</div>
                    <div class="co2-pop-row"><span>CO₂ / ora</span><b>${n.co2 != null ? n.co2 + ' g' : '—'}</b></div>
                    <div class="co2-pop-row"><span>Rete locale</span><b>${n.intensity != null ? n.intensity + ' gCO₂/kWh' : '—'}</b></div>
                    <span class="co2-pop-badge ${n.eu ? 'eu' : 'non-eu'}">${n.eu ? '✓ UE' : '✗ Extra-UE'}</span>
                </div>`);
        });

        // Legenda: barra a gradiente blu → rosso
        const legend = L.control({ position: 'bottomleft' });
        legend.onAdd = function () {
            const d = L.DomUtil.create('div', 'co2-legend');
            d.innerHTML = `
                <div class="co2-legend-t">Intensità di rete <span>gCO₂/kWh</span></div>
                <div class="co2-legend-bar"></div>
                <div class="co2-legend-scale"><span>0</span><span>350</span><span>${CO2_MAX}+</span></div>`;
            return d;
        };
        legend.addTo(map);
    </script>
@endpush
