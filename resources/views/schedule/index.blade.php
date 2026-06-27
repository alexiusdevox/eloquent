@extends('layouts.app')

@section('title', 'Quando eseguire')

@push('head')
    @include('partials._glass')
    <style>
        .sched-top { display: flex; align-items: flex-end; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.2rem; }
        .field-inline label { display: block; font-weight: 600; margin-bottom: .35rem; color: var(--g-700); font-size: .92rem; }
        .field-inline select { min-width: 260px; }
        /* raccomandazione: banner di vetro con accento (verde = ora, ambra = aspetta) */
        .reco { display: flex; gap: .9rem; align-items: flex-start; padding: 1.1rem 1.3rem; border-radius: var(--radius-sm);
            background: linear-gradient(135deg, rgba(255,255,255,.42), rgba(255,255,255,.16));
            border: 1px solid rgba(255,255,255,.6); border-left: 4px solid var(--g-500); line-height: 1.5; }
        .reco.wait { border-left-color: #f4b740; }
        .reco .ico { font-size: 1.5rem; line-height: 1; }
        .reco strong { color: var(--g-700); }
        .disclaimer { color: var(--muted); font-size: .85rem; margin: 1rem 0 0; }
        #chart { margin-top: .4rem; }
    </style>
@endpush

@section('content')
    <div class="dash">
        <div>
            <h1>Quando eseguire i carichi</h1>
            <span class="sub">Stesso lavoro, meno CO₂: scegli l'ora in cui la rete è più verde.</span>
        </div>
        @if ($forecast)
            @php $best = $forecast['best']; @endphp
            <div class="dash-kpis">
                <div>
                    <div class="n">{{ $best['in'] === 0 ? 'Adesso' : $best['label'] }}</div>
                    <div class="t">Finestra migliore</div>
                </div>
                <div>
                    <div class="n">−{{ $forecast['savingPct'] }}%</div>
                    <div class="t">CO₂ risparmiata</div>
                </div>
                <div>
                    <div class="n">{{ $forecast['now'] }}</div>
                    <div class="t">gCO₂/kWh ora</div>
                </div>
            </div>
        @endif
    </div>

    <div class="glass" style="margin-bottom:1.5rem;">
        <form method="GET" class="sched-top">
            <div class="field-inline">
                <label for="node">Nodo</label>
                <select id="node" name="node" onchange="this.form.submit()">
                    @foreach ($nodes as $n)
                        <option value="{{ $n->id }}" @selected($node && $n->id === $node->id)>
                            {{ $n->name }} ({{ $n->country_code }})
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        @if (! $forecast)
            <p class="muted" style="margin:0;">Nessun nodo con intensità di carbonio impostata.</p>
        @else
            <div class="reco {{ $best['in'] === 0 ? '' : 'wait' }}">
                @if ($best['in'] === 0)
                    <span class="ico">🟢</span>
                    <span><strong>È già il momento migliore.</strong> Esegui adesso: la rete è a
                        {{ $forecast['now'] }} gCO₂/kWh.</span>
                @else
                    <span class="ico">⏳</span>
                    <span><strong>Conviene aspettare le {{ $best['label'] }}</strong>
                        (fra {{ $best['in'] }} {{ $best['in'] === 1 ? 'ora' : 'ore' }}):
                        <strong>−{{ $forecast['savingPct'] }}%</strong> di CO₂
                        ({{ $forecast['now'] }} → {{ $best['intensity'] }} gCO₂/kWh).</span>
                @endif
            </div>
        @endif
    </div>

    @if ($forecast)
        <div class="glass">
            <div class="glass-head">
                <h2>Prossime 24 ore</h2>
                <span class="unit">gCO₂/kWh (stima)</span>
            </div>
            <canvas id="chart" height="110"></canvas>
            @if ($forecast['live'])
                <p class="disclaimer">✅ Forecast reale di Electricity Maps per {{ $node->country_code }}, aggiornato ogni ora.</p>
            @else
                <p class="disclaimer">⚠️ Forecast live non disponibile per questa zona: stima su curva giornaliera tipica,
                    indica l'andamento non il valore esatto.</p>
            @endif
        </div>
    @endif
@endsection

@push('scripts')
@if ($forecast)
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const hours = @json($forecast['hours']);
        const bestIn = @json($forecast['best']['in']);

        new Chart(document.getElementById('chart'), {
            type: 'bar',
            data: {
                labels: hours.map(h => h.label),
                datasets: [{
                    label: 'gCO₂/kWh (stima)',
                    data: hours.map(h => h.intensity),
                    borderRadius: 5,
                    backgroundColor: hours.map((h, i) =>
                        i === bestIn ? '#09B355' : (i === 0 ? '#2563eb' : 'rgba(9,179,85,.32)')),
                }],
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: { title: { display: true, text: 'gCO₂/kWh' }, grid: { color: 'rgba(20,60,90,.08)' } },
                    x: { grid: { display: false } },
                },
            },
        });
    </script>
@endif
@endpush
