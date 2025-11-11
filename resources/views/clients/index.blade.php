@extends('layouts.app')
@section('title','Clients')
@section('content')
<a class="btn" href="{{ route('clients.create') }}">+ Nouveau client</a>
<table class="table">
<thead><tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Points</th><th>Actions</th></tr></thead>
<tbody>
@foreach($clients as $c)
<tr>
  <td>{{ $c->name }}</td>
  <td>{{ $c->email }}</td>
  <td>{{ $c->phone }}</td>
  <td>{{ $c->loyaltyPoints }}</td>
  <td>
    <a href="{{ route('clients.edit',$c) }}">Edit</a>
    <form action="{{ route('clients.destroy',$c) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button onclick="return confirm('Supprimer ?')">Suppr</button></form>
  </td>
</tr>
@endforeach
</tbody>
</table>
{{ $clients->links() }}
@endsection
