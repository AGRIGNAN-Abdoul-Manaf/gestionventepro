@extends('layouts.app')
@section('title','Créer catégorie')
@section('content')
<form method="POST" action="{{ route('categories.store') }}">
  @csrf
  <label>Nom</label><input name="name" required>
  <label>Description</label><textarea name="description"></textarea>
  <button class="btn" type="submit">Enregistrer</button>
</form>
@endsection
