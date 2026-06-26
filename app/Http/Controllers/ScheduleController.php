<?php

namespace App\Http\Controllers;

use App\Models\Node;
use App\Support\CarbonForecast;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * "Quando eseguire": miglior finestra verde nelle prossime 24h per un nodo.
     */
    public function index(Request $request): View
    {
        $nodes = Node::whereNotNull('carbon_intensity')->orderBy('name')->get();
        $node = $nodes->firstWhere('id', $request->integer('node')) ?? $nodes->first();

        $forecast = $node
            ? CarbonForecast::next24h($node->carbon_intensity, now()->hour)
            : null;

        return view('schedule.index', compact('nodes', 'node', 'forecast'));
    }
}
