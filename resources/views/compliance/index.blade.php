@extends('layouts.app')

@section('title', 'Conformità UE')

@push('head')
    <style>
        @media print {
            header, .no-print { display: none !important; }
            main { margin: 0; }
        }
        .seal { border: 2px solid var(--green); border-radius: 8px; padding: 1rem 1.5rem; background: var(--green-soft); }
    </style>
@endpush

@section('content')
    <h1>Certificato di conformità — Data Residency UE</h1>
    <p class="muted">Generato il {{ $generatedAt->format('d/m/Y H:i') }} · GDPR / sovranità dei dati</p>

    <div class="seal">
        @if ($nonCompliant->isEmpty())
            ✅ <strong>Conforme.</strong> Tutti i {{ $compliant->count() }} nodi risiedono nell'Unione Europea.
        @else
            ⚠️ <strong>Non conforme.</strong> {{ $nonCompliant->count() }} nodo/i risiedono fuori dall'UE e vanno migrati o dismessi.
        @endif
    </div>

    <p class="no-print" style="margin-top:1rem;">
        <button class="btn" onclick="window.print()">🖨️ Stampa / salva PDF</button>
    </p>

    @if ($nonCompliant->isNotEmpty())
        <h2 style="color:#a32020;">Nodi fuori UE</h2>
        <table>
            <thead><tr><th>Nome</th><th>Paese</th><th>Provider</th></tr></thead>
            <tbody>
                @foreach ($nonCompliant as $node)
                    <tr><td>{{ $node->name }}</td><td>{{ $node->country_code }}</td><td>{{ $node->provider ?? '—' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Nodi conformi ({{ $compliant->count() }})</h2>
    <table>
        <thead><tr><th>Nome</th><th>Paese</th><th>Provider</th><th>Stato</th></tr></thead>
        <tbody>
            @forelse ($compliant as $node)
                <tr>
                    <td>{{ $node->name }}</td>
                    <td>{{ $node->country_code }} <span class="badge ok">UE ✓</span></td>
                    <td>{{ $node->provider ?? '—' }}</td>
                    <td>{{ $node->is_active ? 'Attivo' : 'Inattivo' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Nessun nodo conforme.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
