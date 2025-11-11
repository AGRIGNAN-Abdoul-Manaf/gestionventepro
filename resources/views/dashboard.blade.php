@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="grid">
  <div class="card">
    <h3>Ventes totales</h3>
    <p>{{ \App\Models\Sale::sum('totalAmount') }} CFA</p>
  </div>
  <div class="card">
    <h3>Produits</h3>
    <p>{{ \App\Models\Product::count() }}</p>
  </div>
  <div class="card">
    <h3>Clients</h3>
    <p>{{ \App\Models\Client::count() }}</p>
  </div>
  <div class="card">
    <h3>Catégories</h3>
    <p>{{ \App\Models\Category::count() }}</p>
  </div>
</div>

<div class="card">
  <h3>Dernières ventes</h3>
  <table class="table">
    <thead><tr><th>#</th><th>Client</th><th>Total</th><th>Date</th><th></th></tr></thead>
    <tbody>
      @foreach(\App\Models\Sale::with('client')->orderByDesc('date')->take(6)->get() as $s)
      <tr>
        <td>{{ $s->id }}</td>
        <td>{{ $s->client->name ?? '—' }}</td>
        <td>{{ $s->totalAmount }}</td>
        <td>{{ $s->date->format('Y-m-d H:i') }}</td>
        <td><a href="{{ route('sales.show',$s) }}">Voir</a></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
