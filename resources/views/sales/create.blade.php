@extends('layouts.app')
@section('title','Créer vente')
@section('content')
<form method="POST" action="{{ route('sales.store') }}">
  @csrf
  <label>Client</label>
  <select name="client_id">@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>

  <h4>Articles</h4>
  <div id="items">
    <div class="item-row">
      <select name="items[0][product_id]">@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->marque }} {{ $p->modele }} ({{ $p->price }})</option>@endforeach</select>
      <input type="number" name="items[0][quantity]" value="1" min="1">
    </div>
  </div>
  <p><button type="button" onclick="addRow()">+ Ajouter produit</button></p>

  <label>Méthode paiement</label>
  <select name="paymentMethod"><option>Cash</option><option>Card</option><option>Mobile money</option></select>

  <button class="btn" type="submit">Enregistrer vente</button>
</form>

<script>
let idx=1;
function addRow(){
  const wrapper = document.getElementById('items');
  const html = `<div class="item-row">
    <select name="items[${idx}][product_id]">@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->marque }} {{ $p->modele }} ({{ $p->price }})</option>@endforeach</select>
    <input type="number" name="items[${idx}][quantity]" value="1" min="1">
    <button type="button" onclick="this.parentNode.remove()">x</button>
  </div>`;
  wrapper.insertAdjacentHTML('beforeend', html);
  idx++;
}
</script>
@endsection
