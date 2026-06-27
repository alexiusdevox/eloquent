@extends('layouts.app')

@section('title', 'Modifica nodo')

@push('head')
    @include('partials._glass')
    <style>
        .back { margin: 0 0 1.2rem; }
        .back a { font-weight: 600; }
        .form-card { max-width: 760px; }
        .danger-zone { max-width: 760px; margin-top: 1.6rem; border-color: rgba(192,57,43,.3); }
        .danger-zone h2 { margin: 0 0 .3rem; color: var(--danger); font-size: 1.1rem; }
        .danger-zone p { margin: 0 0 1rem; color: var(--muted); font-size: .92rem; }
    </style>
@endpush

@section('content')
    <p class="back"><a href="{{ route('nodes.index') }}">&larr; Tutti i nodi</a></p>

    <div class="dash">
        <div>
            <h1>Modifica «{{ $node->name }}»</h1>
            <span class="sub">
                <span class="flag">{{ $node->flag }}</span> {{ $node->country_code }}
                @if ($node->provider) · {{ $node->provider }} @endif
            </span>
        </div>
    </div>

    <div class="glass form-card">
        @include('nodes._form', ['action' => route('nodes.update', $node), 'method' => 'PUT'])
    </div>

    <div class="glass danger-zone">
        <h2>Zona pericolosa</h2>
        <p>L'eliminazione rimuove il nodo e tutto il suo storico di letture. Non è reversibile.</p>
        <form method="POST" action="{{ route('nodes.destroy', $node) }}"
              onsubmit="return confirm('Eliminare definitivamente questo nodo e il suo storico?');">
            @csrf
            @method('DELETE')
            <x-button type="submit" variant="danger">Elimina nodo</x-button>
        </form>
    </div>
@endsection
