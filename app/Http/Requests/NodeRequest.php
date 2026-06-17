<?php

namespace App\Http\Requests;

use App\Models\Node;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // niente auth per ora (vedi SVILUPPO.md)
    }

    /**
     * Normalizza i dati prima della validazione:
     * la checkbox "attivo", se non spuntata, non arriva nella request.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'country_code' => strtoupper((string) $this->input('country_code')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'provider' => ['nullable', 'string', 'max:255'],
            // Cuore della data residency: il paese DEVE essere nell'UE.
            'country_code' => ['required', 'string', 'size:2', Rule::in(Node::EU_COUNTRIES)],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'power_watts' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'carbon_intensity' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'country_code.in' => 'Solo nodi nell\'Unione Europea sono ammessi (sovranità dei dati).',
        ];
    }
}
