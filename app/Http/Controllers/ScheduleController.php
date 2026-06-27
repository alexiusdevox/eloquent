<?php

namespace App\Http\Controllers;

use App\Models\Node;
use App\Support\CarbonForecastLive;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * "Quando eseguire": miglior finestra verde nelle prossime 24h per un nodo.
     * Forecast reale (Electricity Maps) con fallback alla curva tipica.
     */
    public function index(Request $request, CarbonForecastLive $forecaster): View
    {
        $nodes = Node::whereNotNull('carbon_intensity')->orderBy('name')->get();
        $node = $nodes->firstWhere('id', $request->integer('node')) ?? $nodes->first();

        $forecast = $node
            ? $forecaster->next24h($node->country_code, $node->carbon_intensity)
            : null;

        return view('schedule.index', compact('nodes', 'node', 'forecast'));
    }
}
