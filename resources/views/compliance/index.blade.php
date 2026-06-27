@extends('layouts.app')

@section('title', 'Conformità UE')

@push('head')
    @include('partials._glass')
    <style>
        /* esito: banner di vetro con accento (verde = conforme, rosso = no) */
        .verdict { display: flex; gap: .9rem; align-items: flex-start; padding: 1.1rem 1.3rem;
            border-radius: var(--radius-sm); line-height: 1.5; margin-bottom: 1.2rem;
            background: linear-gradient(135deg, rgba(255,255,255,.42), rgba(255,255,255,.16));
            border: 1px solid rgba(255,255,255,.6); border-left: 4px solid var(--g-500); }
        .verdict.bad { border-left-color: var(--danger); }
        .verdict .ico { font-size: 1.5rem; line-height: 1; }
        .verdict strong { color: var(--g-700); }
        .verdict.bad strong { color: var(--danger); }
        .glass + .glass { margin-top: 1.5rem; }
        .glass-head h2.danger { color: var(--danger); }

        /* in stampa: niente vetro/ombre, il certificato esce pulito */
        @media print {
            header, .site-footer, .no-print { display: none !important; }
            main { margin: 0; padding: 0; max-width: none; }
            .dash, .glass { background: #fff !important; border: 1px solid #ccc !important;
                box-shadow: none !important; backdrop-filter: none !important; -webkit-backdrop-filter: none !important; }
            .dash::after, .glass::after { display: none !important; }
            .verdict { background: #fff !important; }
        }
    </style>
@endpush

@section('content')
    @php $total = $compliant->count() + $nonCompliant->count(); @endphp

    <div class="dash">
        <div>
            <h1>Certificato di conformità — Data Residency UE</h1>
            <span class="sub">Generato il {{ $generatedAt->format('d/m/Y H:i') }} · GDPR / sovranità dei dati</span>
        </div>
        <div class="dash-kpis">
            <div>
                <div class="n">{{ $compliant->count() }}/{{ $total }}</div>
                <div class="t">Conformi UE</div>
            </div>
            <div>
                <div class="n">{{ $nonCompliant->count() }}</div>
                <div class="t">Fuori UE</div>
            </div>
        </div>
    </div>

    <div class="glass">
        <div class="verdict {{ $nonCompliant->isEmpty() ? '' : 'bad' }}">
            @if ($nonCompliant->isEmpty())
                <span class="ico">✅</span>
                <span><strong>Conforme.</strong> Tutti i {{ $compliant->count() }} nodi risiedono nell'Unione Europea.</span>
            @else
                <span class="ico">⚠️</span>
                <span><strong>Non conforme.</strong> {{ $nonCompliant->count() }} nodo/i risiedono fuori dall'UE
                    e vanno migrati o dismessi.</span>
            @endif
        </div>
        <p class="no-print" style="margin:0;">
            <x-button onclick="window.print()">🖨️ Stampa / salva PDF</x-button>
        </p>
    </div>

    @if ($nonCompliant->isNotEmpty())
        <div class="glass">
            <div class="glass-head"><h2 class="danger">Nodi fuori UE</h2><span class="unit">da migrare</span></div>
            <table>
                <thead><tr><th>Nome</th><th>Paese</th><th>Provider</th></tr></thead>
                <tbody>
                    @foreach ($nonCompliant as $node)
                        <tr>
                            <td>{{ $node->name }}</td>
                            <td><span class="flag">{{ $node->flag }}</span> {{ $node->country_code }}</td>
                            <td>{{ $node->provider ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="glass">
        <div class="glass-head"><h2>Nodi conformi</h2><span class="unit">{{ $compliant->count() }} nodi</span></div>
        <table>
            <thead><tr><th>Nome</th><th>Paese</th><th>Provider</th><th>Stato</th></tr></thead>
            <tbody>
                @forelse ($compliant as $node)
                    <tr>
                        <td>{{ $node->name }}</td>
                        <td><span class="flag">{{ $node->flag }}</span> {{ $node->country_code }}
                            <x-badge tone="eu">UE ✓</x-badge></td>
                        <td>{{ $node->provider ?? '—' }}</td>
                        <td>
                            <span class="status {{ $node->is_active ? 'on' : 'off' }}">
                                <span class="d"></span>{{ $node->is_active ? 'Attivo' : 'Spento' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Nessun nodo conforme.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
