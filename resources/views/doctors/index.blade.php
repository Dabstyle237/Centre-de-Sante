@extends('layouts.app')

@section('title', 'Liste des Médecins')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-800">Médecins</h1>
    <a href="{{ route('doctors.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Ajouter un Médecin
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-bold">Nom</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Matricule</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Spécialité</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Email</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Téléphone</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Statut</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($doctors as $doctor)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $doctor->name }}</td>
                    <td class="px-6 py-4">{{ $doctor->code ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $doctor->specialty ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $doctor->email ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $doctor->phone ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($doctor->status)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                @if($doctor->status === 'active') bg-green-100 text-green-800
                                @elseif($doctor->status === 'on_leave') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $doctor->status === 'active' ? 'Actif' : ($doctor->status === 'on_leave' ? 'En congé' : 'Inactif') }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('doctors.show', $doctor) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                        <a href="{{ route('doctors.edit', $doctor) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                        <form action="{{ route('doctors.destroy', $doctor) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucun médecin trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
