<!-- resources/views/reports/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Rapport #{{ $report->id }}</h1>

    <p><strong>Titre :</strong> {{ $report->title }}</p>
    <p><strong>Date :</strong> {{ $report->dateGeneran }}</p>
    <p><strong>Contenu :</strong></p>
    <p>{{ $report->content }}</p>

    <a href="{{ route('reports.index') }}" class="mt-4 inline-block text-blue-600 hover:underline">Retour à la liste</a>
</div>
@endsection
