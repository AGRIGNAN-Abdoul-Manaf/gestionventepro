<!-- resources/views/reports/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Liste des rapports</h1>

    @if($reports->count())
        <table class="min-w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Titre</th>
                    <th class="p-2 border">Date</th>
                    <th class="p-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td class="p-2 border">{{ $report->id }}</td>
                        <td class="p-2 border">{{ $report->title }}</td>
                        <td class="p-2 border">{{ $report->dateGeneran }}</td>
                        <td class="p-2 border">
                            <a href="{{ route('reports.show', $report->id) }}" class="text-blue-600 hover:underline">Voir</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $reports->links() }}
        </div>
    @else
        <p>Aucun rapport trouvé.</p>
    @endif
</div>
@endsection
