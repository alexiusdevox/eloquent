@extends('layouts.app')

@section('title', 'Nuovo nodo')

@section('content')
    <h1>Nuovo nodo</h1>
    @include('nodes._form', ['action' => route('nodes.store'), 'method' => 'POST'])
@endsection
