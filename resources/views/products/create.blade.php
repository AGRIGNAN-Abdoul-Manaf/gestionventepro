@extends('layouts.app')
@section('title','Créer produit')
@section('content')
<form method="POST" action="{{ route('products.store') }}">
  @csrf
  <label>Marque</label><input name="marque" required>
  <label>Modèle</label><input name="modele" required>
  <label>Prix</label><input name="price" type="number" step="0.01" required>
  <label>Stock</label><input name="stock" type="number" value="0">
  <label>Catégorie</label>
  <select name="category_id">@foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach</select>
  <button class="btn" type="submit">Enregistrer</button>
</form>
@endsection
