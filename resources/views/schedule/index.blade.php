@extends('layouts.app')

@section('title', 'Quando eseguire')

@section('content')
    <h1>🕒 Quando eseguire i carichi</h1>
    <p class="muted">
        Stesso lavoro, meno CO₂: scegli l'orario in cui la rete elettrica è più verde.
    </p>

    {{-- Selettore nodo (GET: ricarica la pagina con ?node=) --}}
    <form method="GET" style="margin-bottom:1.5rem;">
        <label for="node">Nodo</label>
        <select id="node" name="node" onchange="this.form.submit()"
                style="padding:.5rem;border:1px solid var(--border);border-radius:6px;font-size:1rem;">
            @foreach ($nodes as $n)
                <option value="{{ $n->id }}" @selected($node && $n->id === $node->id)>
                    {{ $n->name }} ({{ $n->country_code }})
                </option>
            @endforeach
        </select>
    </form>

    @if (! $forecast)
        <p class="muted">Nessun nodo con intensità di carbonio impostata.</p>
    @else
        @php $best = $forecast['best']; @endphp

        <x-callout>
            @if ($best['in'] === 0)
                🟢 <strong>È già il momento migliore.</strong> Esegui adesso:
                la rete è a {{ $forecast['now'] }} gCO₂/kWh.
            @else
                ⏳ <strong>Conviene aspettare le {{ $best['label'] }}</strong>
                (fra {{ $best['in'] }} {{ $best['in'] === 1 ? 'ora' : 'ore' }}):
                <strong>−{{ $forecast['savingPct'] }}%</strong> di CO₂
                ({{ $forecast['now'] }} → {{ $best['intensity'] }} gCO₂/kWh).
            @endif
        </x-callout>

        <canvas id="chart" height="110" style="margin-top:1.5rem;"></canvas>

        <p class="muted" style="margin-top:1rem;font-size:.85rem;">
            ⚠️ Stima basata su una curva giornaliera tipica, non su un forecast reale.
            Indica l'andamento, non il valore esatto ora per ora.
        </p>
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
                    backgroundColor: hours.map((h, i) =>
                        i === bestIn ? '#1f7a3d' : (i === 0 ? '#2563eb' : '#9cc89c')),
                }],
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { title: { display: true, text: 'gCO₂/kWh' } } },
            },
        });
    </script>
@endif
@endpush
