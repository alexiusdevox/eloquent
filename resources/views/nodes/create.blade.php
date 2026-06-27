@extends('layouts.app')

@section('title', 'Nuovo nodo')

@push('head')
    @include('partials._glass')
    <style>
        .back { margin: 0 0 1.2rem; }
        .back a { font-weight: 600; }
        .form-card { max-width: 760px; }
    </style>
@endpush

@section('content')
    <p class="back"><a href="{{ route('nodes.index') }}">&larr; Tutti i nodi</a></p>

    <div class="dash">
        <div>
            <h1>Nuovo nodo</h1>
            <span class="sub"><span class="pulse"></span> Aggiungi un server: nome, paese UE, consumo</span>
        </div>
    </div>

    <div class="glass form-card">
        @include('nodes._form', ['action' => route('nodes.store'), 'method' => 'POST'])
    </div>
@endsection
