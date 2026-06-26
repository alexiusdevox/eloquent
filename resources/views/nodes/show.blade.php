@extends('layouts.app')

@section('title', $node->name)

@section('content')
    <p><a href="{{ route('nodes.index') }}">&larr; Tutti i nodi</a></p>
    <h1>
        {{ $node->name }}
        <x-badge :tone="$node->is_eu_compliant ? 'eu' : 'non-eu'">
            {{ $node->is_eu_compliant ? 'UE ✓' : 'Extra-UE ✗' }}
        </x-badge>
    </h1>

    <div class="stats">
        <x-stat-card :value="$node->country_code" label="Paese" />
        <x-stat-card :value="($node->power_watts ?? '—').' W'" label="Consumo nominale" />
        <x-stat-card :value="$node->carbon_intensity ?? '—'" label="gCO₂/kWh" />
        <x-stat-card :value="($node->co2_per_hour ?? '—').' g'" label="CO₂ stimata / ora" />
    </div>

    <p>
        Provider: <strong>{{ $node->provider ?? '—' }}</strong> ·
        Stato: <strong>{{ $node->is_active ? '🟢 Attivo' : '⚪ Inattivo' }}</strong> ·
        <a href="{{ route('nodes.edit', $node) }}">Modifica</a>
    </p>

    <h2>Andamento ultime 24h</h2>
    @if ($series->isEmpty())
        <p class="muted">Nessuna lettura registrata.</p>
    @else
        <canvas id="chart" height="110"></canvas>
    @endif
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
                    { label: 'Consumo (W)', data: series.map(p => p.watts), borderColor: '#1f7a3d', yAxisID: 'y', tension: .3 },
                    { label: 'CO₂ (g/h)', data: series.map(p => p.co2), borderColor: '#a32020', yAxisID: 'y1', tension: .3 },
                ],
            },
            options: {
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: { type: 'linear', position: 'left', title: { display: true, text: 'Watt' } },
                    y1: { type: 'linear', position: 'right', title: { display: true, text: 'gCO₂/h' }, grid: { drawOnChartArea: false } },
                },
            },
        });
    </script>
@endif
@endpush
