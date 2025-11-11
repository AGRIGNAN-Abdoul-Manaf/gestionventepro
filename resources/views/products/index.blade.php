@extends('layouts.app')
@section('title','Produits')
@section('content')
<a class="btn" href="{{ route('products.create') }}">+ Nouveau produit</a>
<table class="table">
<thead><tr><th>Marque</th><th>Modèle</th><th>Prix</th><th>Stock</th><th>Catégorie</th><th>Actions</th></tr></thead>
<tbody>
@foreach($products as $p)
<tr>
  <td>{{ $p->marque }}</td>
  <td>{{ $p->modele }}</td>
  <td>{{ $p->price }}</td>
  <td>{{ $p->stock }}</td>
  <td>{{ $p->category->name ?? '—' }}</td>
  <td>
    <a href="{{ route('products.edit',$p) }}">Edit</a>
    <form action="{{ route('products.destroy',$p) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button onclick="return confirm('Supprimer ?')">Suppr</button></form>
  </td>
</tr>
@endforeach
</tbody>
</table>
{{ $products->links() }}
@endsection
