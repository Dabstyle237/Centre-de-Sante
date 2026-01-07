@extends('layouts.app')

@section('title', 'Liste des Médicaments')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-800">Médicaments</h1>
    <a href="{{ route('medications.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Ajouter un Médicament
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-bold">Nom</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Quantité</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Stock min.</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Catégorie</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Prix</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($medications as $medication)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $medication->name }}</td>
                    <td class="px-6 py-4">{{ $medication->quantity }}</td>
                    <td class="px-6 py-4">{{ $medication->min_stock }}</td>
                    <td class="px-6 py-4">{{ $medication->category ?? '-' }}</td>
                    <td class="px-6 py-4">{{ number_format($medication->price, 0, ',', ' ') }} FCFA</td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('medications.show', $medication) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                        <a href="{{ route('medications.edit', $medication) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                        <form action="{{ route('medications.destroy', $medication) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucun médicament trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
