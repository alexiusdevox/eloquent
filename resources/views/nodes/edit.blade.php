@extends('layouts.app')

@section('title', 'Modifica nodo')

@section('content')
    <h1>Modifica «{{ $node->name }}»</h1>
    @include('nodes._form', ['action' => route('nodes.update', $node), 'method' => 'PUT'])

    <hr style="margin:2rem 0;">
    <form method="POST" action="{{ route('nodes.destroy', $node) }}"
          onsubmit="return confirm('Eliminare definitivamente questo nodo e il suo storico?');">
        @csrf
        @method('DELETE')
        <x-button type="submit" variant="danger">Elimina nodo</x-button>
    </form>
@endsection
