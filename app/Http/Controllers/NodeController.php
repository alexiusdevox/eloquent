<?php

namespace App\Http\Controllers;

use App\Http\Requests\NodeRequest;
use App\Models\Node;
use App\Support\CarbonIntensity;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NodeController extends Controller
{
    public function index(CarbonIntensity $carbon): View
    {
        $nodes = Node::orderBy('name')->get();

        // Intensità live per TUTTI i 27 paesi UE (serve a colorare la mappa). Una
        // volta, in parallelo, cached. Nessun fallback statico: dove l'API non dà
        // il dato, carbon_intensity = null → CO2 mostra "—".
        $euIntensity = $carbon->forCountries(Node::EU_COUNTRIES);
        $nodes->each(fn (Node $n) => $n->carbon_intensity = $euIntensity[$n->country_code] ?? null);

        // Punti per la mappa: solo nodi geolocalizzati. Calcolati qui, non in Blade
        // (la direttiva @json fatica con gli array dentro le arrow function).
        $mapPoints = $nodes->whereNotNull('latitude')->map(fn ($n) => [
            'name' => $n->name,
            'lat' => $n->latitude,
            'lng' => $n->longitude,
            'co2' => $n->co2_per_hour,
            'intensity' => $n->carbon_intensity,
            'eu' => $n->is_eu_compliant,
        ])->values();

        return view('nodes.index', [
            'nodes' => $nodes,
            'mapPoints' => $mapPoints,
            'euIntensity' => $euIntensity,
            'totalCo2PerHour' => round($nodes->sum('co2_per_hour'), 2),
            'euCompliantCount' => $nodes->where('is_eu_compliant', true)->count(),
        ]);
    }

    public function create(): View
    {
        return view('nodes.create', ['node' => new Node()]);
    }

    public function store(NodeRequest $request): RedirectResponse
    {
        $node = Node::create($request->validated());

        return redirect()->route('nodes.show', $node)
            ->with('status', "Nodo «{$node->name}» creato.");
    }

    public function show(Node $node, CarbonIntensity $carbon): View
    {
        // Solo intensità live per questo paese (null se l'API non la dà).
        $intensity = $carbon->forCountries([$node->country_code])[$node->country_code] ?? null;
        $node->carbon_intensity = $intensity;

        // Serie temporale per il grafico: consumo e CO2 stimata per lettura.
        $series = $node->readings()
            ->orderBy('recorded_at')
            ->get()
            ->map(fn ($r) => [
                'time' => $r->recorded_at->format('d/m H:i'),
                'watts' => $r->power_watts,
                'co2' => $intensity
                    ? round($r->power_watts / 1000 * $intensity, 2)
                    : null,
            ]);

        return view('nodes.show', compact('node', 'series'));
    }

    public function edit(Node $node): View
    {
        return view('nodes.edit', compact('node'));
    }

    public function update(NodeRequest $request, Node $node): RedirectResponse
    {
        $node->update($request->validated());

        return redirect()->route('nodes.show', $node)
            ->with('status', "Nodo «{$node->name}» aggiornato.");
    }

    public function destroy(Node $node): RedirectResponse
    {
        $node->delete();

        return redirect()->route('nodes.index')
            ->with('status', "Nodo «{$node->name}» eliminato.");
    }
}
