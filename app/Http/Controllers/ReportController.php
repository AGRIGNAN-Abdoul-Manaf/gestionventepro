<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::orderByDesc('dateGeneran')->paginate(20);
        return view('reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }

    // Générer facture PDF pour une vente (optionnel)
    public function saleInvoice(Sale $sale)
    {
        $sale->load('orderLines.product', 'client', 'user');

        // Ici tu peux générer un PDF ou une vue
        return view('reports.invoice', compact('sale'));
    }
}
