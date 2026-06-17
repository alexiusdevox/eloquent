{{-- Partial condiviso da create.blade.php e edit.blade.php.
     Si aspetta: $node (modello, anche vuoto) e $action (URL), $method ('POST'|'PUT'). --}}
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div class="field">
        <label for="name">Nome *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $node->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="provider">Provider</label>
        <input type="text" id="provider" name="provider" value="{{ old('provider', $node->provider) }}">
        @error('provider') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="country_code">Paese (UE) *</label>
        <select id="country_code" name="country_code" required style="width:100%;padding:.5rem;border:1px solid #cfe6cf;border-radius:6px;font-size:1rem;">
            <option value="">— seleziona —</option>
            @foreach (\App\Models\Node::EU_COUNTRIES as $code)
                <option value="{{ $code }}" @selected(old('country_code', $node->country_code) === $code)>{{ $code }}</option>
            @endforeach
        </select>
        @error('country_code') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="grid2">
        <div class="field">
            <label for="latitude">Latitudine</label>
            <input type="number" step="0.000001" id="latitude" name="latitude" value="{{ old('latitude', $node->latitude) }}">
            @error('latitude') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="longitude">Longitudine</label>
            <input type="number" step="0.000001" id="longitude" name="longitude" value="{{ old('longitude', $node->longitude) }}">
            @error('longitude') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="grid2">
        <div class="field">
            <label for="power_watts">Consumo (Watt)</label>
            <input type="number" id="power_watts" name="power_watts" value="{{ old('power_watts', $node->power_watts) }}">
            @error('power_watts') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="carbon_intensity">Intensità carbonio (gCO₂/kWh)</label>
            <input type="number" step="0.01" id="carbon_intensity" name="carbon_intensity" value="{{ old('carbon_intensity', $node->carbon_intensity) }}">
            @error('carbon_intensity') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="field">
        <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $node->is_active ?? true))> Nodo attivo</label>
    </div>

    <button type="submit" class="btn">Salva</button>
    <a href="{{ route('nodes.index') }}" class="btn secondary">Annulla</a>
</form>
