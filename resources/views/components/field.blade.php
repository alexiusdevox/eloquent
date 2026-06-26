@props([
    'label',
    'for' => null,    // id dell'input associato
    'error' => null,  // messaggio d'errore sotto il campo
])

<div class="field">
    <label @if ($for) for="{{ $for }}" @endif>{{ $label }}</label>
    {{ $slot }}
    @if ($error)
        <div class="error">{{ $error }}</div>
    @endif
</div>
