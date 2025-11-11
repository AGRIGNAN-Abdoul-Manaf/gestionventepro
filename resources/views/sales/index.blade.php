@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Liste des ventes</h1>

    <table class="table-auto w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Client</th>
                <th class="border px-4 py-2">Produit</th>
                <th class="border px-4 py-2">Quantité</th>
                <th class="border px-4 py-2">Prix Total</th>
                <th class="border px-4 py-2">Date</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
            <tr>
                <td class="border px-4 py-2">{{ $sale->id }}</td>
                <td class="border px-4 py-2">{{ $sale->client->name ?? 'N/A' }}</td>
                <td class="border px-4 py-2">
                    @foreach($sale->products as $product)
                        {{ $product->name }}@if(!$loop->last), @endif
                    @endforeach
                </td>
                <td class="border px-4 py-2">{{ $sale->quantity }}</td>
                <td class="border px-4 py-2">{{ $sale->total_price }} FCFA</td>
                <td class="border px-4 py-2">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                <td class="border px-4 py-2">
                    <a href="{{ route('sales.show', $sale->id) }}" class="text-blue-500 hover:underline">Voir</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="border px-4 py-2 text-center">Aucune vente trouvée</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        <!-- Pagination -->
        {{ $sales->links() }}
    </div>
</div>
@endsection
