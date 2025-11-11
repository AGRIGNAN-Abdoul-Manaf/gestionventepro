@extends('layouts.app')
@section('title','Editer catégorie')
@section('content')
<form method="POST" action="{{ route('categories.update',$category) }}">@csrf @method('PUT')
  <label>Nom</label><input name="name" value="{{ $category->name }}" required>
  <label>Description</label><textarea name="description">{{ $category->description }}</textarea>
  <button class="btn" type="submit">Mettre à jour</button>
</form>
@endsection
