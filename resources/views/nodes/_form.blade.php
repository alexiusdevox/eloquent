{{-- Partial condiviso da create.blade.php e edit.blade.php.
     Si aspetta: $node (modello, anche vuoto) e $action (URL), $method ('POST'|'PUT'). --}}
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <x-field label="Nome *" for="name" :error="$errors->first('name')">
        <input type="text" id="name" name="name" value="{{ old('name', $node->name) }}" required>
    </x-field>

    <x-field label="Provider" for="provider" :error="$errors->first('provider')">
        <input type="text" id="provider" name="provider" value="{{ old('provider', $node->provider) }}">
    </x-field>

    <x-field label="Paese (UE) *" for="country_code" :error="$errors->first('country_code')">
        <select id="country_code" name="country_code" required>
            <option value="">— seleziona —</option>
            @foreach (\App\Models\Node::EU_COUNTRIES as $code)
                <option value="{{ $code }}" @selected(old('country_code', $node->country_code) === $code)>{{ $code }}</option>
            @endforeach
        </select>
    </x-field>

    <div class="grid2">
        <x-field label="Latitudine" for="latitude" :error="$errors->first('latitude')">
            <input type="number" step="0.000001" id="latitude" name="latitude" value="{{ old('latitude', $node->latitude) }}">
        </x-field>
        <x-field label="Longitudine" for="longitude" :error="$errors->first('longitude')">
            <input type="number" step="0.000001" id="longitude" name="longitude" value="{{ old('longitude', $node->longitude) }}">
        </x-field>
    </div>

    <div class="grid2">
        <x-field label="Consumo (Watt)" for="power_watts" :error="$errors->first('power_watts')">
            <input type="number" id="power_watts" name="power_watts" value="{{ old('power_watts', $node->power_watts) }}">
        </x-field>
        <x-field label="Intensità carbonio (gCO₂/kWh)" for="carbon_intensity" :error="$errors->first('carbon_intensity')">
            <input type="number" step="0.01" id="carbon_intensity" name="carbon_intensity" value="{{ old('carbon_intensity', $node->carbon_intensity) }}">
        </x-field>
    </div>

    <div class="field">
        <label class="toggle">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $node->is_active ?? true))>
            <span class="track"></span> Nodo attivo
        </label>
    </div>

    <x-button type="submit">Salva</x-button>
    <x-button variant="secondary" :href="route('nodes.index')">Annulla</x-button>
</form>
