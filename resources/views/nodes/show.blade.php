@extends('layouts.app')

@section('title', $node->name)

@push('head')
    @include('partials._glass')
    <style>
        .back { margin: 0 0 1.2rem; }
        .back a { font-weight: 600; }
        .dash .sub { flex-wrap: wrap; gap: .35rem .7rem; }
        .dash .sub .sep { color: var(--border); }
        #chart { margin-top: .4rem; }
    </style>
@endpush

@section('content')
    <p class="back"><a href="{{ route('nodes.index') }}">&larr; Tutti i nodi</a></p>

    <div class="dash">
        <div>
            <h1>
                {{ $node->name }}
                <x-badge :tone="$node->is_eu_compliant ? 'eu' : 'non-eu'">
                    {{ $node->is_eu_compliant ? 'UE ✓' : 'Extra-UE ✗' }}
                </x-badge>
            </h1>
            <span class="sub">
                <span><span class="flag">{{ $node->flag }}</span> {{ $node->country_code }}</span>
                <span class="sep">·</span>
                <span>Provider: <strong>{{ $node->provider ?? '—' }}</strong></span>
                <span class="sep">·</span>
                <span class="status {{ $node->is_active ? 'on' : 'off' }}">
                    <span class="d"></span>{{ $node->is_active ? 'Attivo' : 'Spento' }}
                </span>
                <span class="sep">·</span>
                <a href="{{ route('nodes.edit', $node) }}">Modifica</a>
            </span>
        </div>
        <div class="dash-kpis">
            <div>
                <div class="n">{{ $node->power_watts ?? '—' }} W</div>
                <div class="t">Consumo</div>
            </div>
            <div>
                <div class="n">
                    <span class="co2-dot" style="background: {{ $node->intensity_color }}"></span>{{ $node->carbon_intensity ?? '—' }}
                </div>
                <div class="t">gCO₂/kWh rete</div>
            </div>
            <div>
                <div class="n">{{ $node->co2_per_hour ?? '—' }} g</div>
                <div class="t">CO₂ / ora</div>
            </div>
        </div>
    </div>

    <div class="glass">
        <div class="glass-head">
            <h2>Andamento ultime 24h</h2>
            <span class="unit">Watt · gCO₂/h</span>
        </div>
        @if ($series->isEmpty())
            <p class="muted">Nessuna lettura registrata.</p>
        @else
            <canvas id="chart" height="110"></canvas>
        @endif
    </div>
@endsection

@push('scripts')
@if ($series->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const series = @json($series);
        new Chart(document.getElementById('chart'), {
            type: 'line',
            data: {
                labels: series.map(p => p.time),
                datasets: [
                    { label: 'Consumo (W)', data: series.map(p => p.watts), borderColor: '#078A42', backgroundColor: 'rgba(7,138,66,.12)', fill: true, yAxisID: 'y', tension: .3 },
                    { label: 'CO₂ (g/h)', data: series.map(p => p.co2), borderColor: '#dc2626', yAxisID: 'y1', tension: .3 },
                ],
            },
            options: {
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { labels: { usePointStyle: true, boxWidth: 8 } } },
                scales: {
                    y: { type: 'linear', position: 'left', title: { display: true, text: 'Watt' } },
                    y1: { type: 'linear', position: 'right', title: { display: true, text: 'gCO₂/h' }, grid: { drawOnChartArea: false } },
                },
            },
        });
    </script>
@endif
@endpush
