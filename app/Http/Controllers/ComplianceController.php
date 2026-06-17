<?php

namespace App\Http\Controllers;

use App\Models\Node;
use Illuminate\View\View;

class ComplianceController extends Controller
{
    /**
     * Report di conformità GDPR / data residency UE.
     * Pagina stampabile (window.print → PDF), nessuna dipendenza esterna.
     */
    public function index(): View
    {
        $nodes = Node::orderBy('country_code')->orderBy('name')->get();

        return view('compliance.index', [
            'compliant' => $nodes->where('is_eu_compliant', true),
            'nonCompliant' => $nodes->where('is_eu_compliant', false),
            'generatedAt' => now(),
        ]);
    }
}
