@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Liste des catégories</h1>

    <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Ajouter une catégorie
    </a>

    <table class="table-auto w-full border-collapse border border-gray-300 mt-4">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Nom</th>
                <th class="border px-4 py-2">Date de création</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td class="border px-4 py-2">{{ $category->id }}</td>
                <td class="border px-4 py-2">{{ $category->name }}</td>
                <td class="border px-4 py-2">{{ $category->created_at->format('d/m/Y') }}</td>
                <td class="border px-4 py-2">
                    <a href="{{ route('categories.edit', $category->id) }}" class="text-yellow-500 hover:underline">Modifier</a> |
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Supprimer cette catégorie ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="border px-4 py-2 text-center text-gray-500">
                    Aucune catégorie trouvée.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        <!-- ✅ Pagination fonctionnelle -->
        {{ $categories->links() }}
    </div>
</div>
@endsection
