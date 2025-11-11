<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;

class SaleController extends Controller
{
    // Liste des ventes avec pagination
    public function index()
    {
        // On récupère les ventes les plus récentes, paginées par 20
        $sales = Sale::orderByDesc('created_at')->paginate(20);
        return view('sales.index', compact('sales'));
    }

    // Afficher une vente spécifique
    public function show(Sale $sale)
    {
        return view('sales.show', compact('sale'));
    }

    // Autres méthodes CRUD si besoin : create, store, edit, update, destroy
}
