@extends('layouts.app')

@section('title', 'Consultations')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Consultations</h1>
    <a href="{{ route('consultations.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Nouvelle consultation
    </a>
</div>

<form class="mb-6">
    <div class="flex gap-2">
        <input name="search" value="{{ $q ?? '' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Rechercher par patient ou médecin...">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Rechercher
        </button>
    </div>
</form>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 font-semibold text-gray-700">Date</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Patient</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Médecin</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Diagnostic</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($consultations as $consultation)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-3">
                        {{ optional($consultation->consulted_at)->format('d/m/Y H:i') ?? '-' }}
                    </td>
                    <td class="px-6 py-3">{{ optional($consultation->patient)->name ?? '-' }}</td>
                    <td class="px-6 py-3">{{ optional($consultation->doctor)->name ?? '-' }}</td>
                    <td class="px-6 py-3">
                        {{ \Illuminate\Support\Str::limit($consultation->diagnosis ?? '-', 40) }}
                    </td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('consultations.show', $consultation) }}" class="text-blue-600 hover:text-blue-800 font-medium">Voir</a>
                        <a href="{{ route('consultations.edit', $consultation) }}" class="text-green-600 hover:text-green-800 font-medium">Éditer</a>
                        <form action="{{ route('consultations.destroy', $consultation) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucune consultation trouvée</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $consultations->links() }}
</div>
@endsection


