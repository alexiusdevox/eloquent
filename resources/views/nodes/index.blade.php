@extends('layouts.app')

@section('title', 'EloquEnt — Nodi')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>#map { height: 380px; border-radius: 8px; margin-bottom: 2rem; }</style>
@endpush

@section('content')
    <h1>Nodi monitorati</h1>
    <p class="muted">Impronta di carbonio &amp; sovranità dei dati UE</p>

    <div class="stats">
        <div class="card"><div class="big">{{ $nodes->count() }}</div><div>Nodi</div></div>
        <div class="card"><div class="big">{{ number_format($totalCo2PerHour, 0, ',', '.') }} g</div><div>CO₂ stimata / ora</div></div>
        <div class="card"><div class="big">{{ $euCompliantCount }}/{{ $nodes->count() }}</div><div>Conformi UE</div></div>
    </div>

    <div id="map"></div>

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
                    <td>{{ $node->country_code }}</td>
                    <td>{{ $node->co2_per_hour !== null ? $node->co2_per_hour.' g' : '—' }}</td>
                    <td>
                        @if ($node->is_eu_compliant)
                            <span class="badge ok">UE ✓</span>
                        @else
                            <span class="badge ko">Extra-UE ✗</span>
                        @endif
                    </td>
                    <td>{{ $node->is_active ? '🟢' : '⚪' }}</td>
                    <td><a href="{{ route('nodes.edit', $node) }}">Modifica</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Nessun nodo. Esegui <code>php artisan db:seed</code>.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const nodes = @json($mapPoints);

        const map = L.map('map').setView([50, 10], 4);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap', maxZoom: 19,
        }).addTo(map);

        nodes.forEach(n => {
            L.marker([n.lat, n.lng]).addTo(map)
                .bindPopup(`<b>${n.name}</b><br>CO₂/h: ${n.co2 ?? '—'} g<br>${n.eu ? '✓ UE' : '✗ Extra-UE'}`);
        });
    </script>
@endpush
