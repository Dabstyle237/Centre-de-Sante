@extends('layouts.app')

@section('title', 'Ordonnances')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Ordonnances</h1>
    <a href="{{ route('prescriptions.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Nouvelle ordonnance
    </a>
</div>

<form class="mb-6">
    <div class="flex gap-2">
        <input name="search" value="{{ $q ?? '' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Rechercher par patient ou médicament...">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Rechercher
        </button>
    </div>
</form>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 font-semibold text-gray-700">Patient</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Médecin</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Médicaments</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Date</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($prescriptions as $prescription)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-3 font-medium">{{ optional(optional($prescription->consultation)->patient)->name ?? '-' }}</td>
                    <td class="px-6 py-3">{{ optional(optional($prescription->consultation)->doctor)->name ?? '-' }}</td>
                    <td class="px-6 py-3">
                        @if($prescription->items->count() > 0)
                            <div class="space-y-1">
                                @foreach($prescription->items->take(2) as $item)
                                    <div class="text-xs">
                                        <span class="font-medium">{{ optional($item->medication)->name ?? '-' }}</span>
                                        <span class="text-gray-500">({{ $item->dosage }})</span>
                                    </div>
                                @endforeach
                                @if($prescription->items->count() > 2)
                                    <div class="text-xs text-gray-500">+{{ $prescription->items->count() - 2 }} autre(s)</div>
                                @endif
                            </div>
                        @else
                            <span class="text-gray-500">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        @if(optional($prescription->consultation)->consulted_at)
                            {{ \Carbon\Carbon::parse($prescription->consultation->consulted_at)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('prescriptions.show', $prescription) }}" class="text-blue-600 hover:text-blue-800 font-medium">Voir</a>
                        <a href="{{ route('prescriptions.edit', $prescription) }}" class="text-green-600 hover:text-green-800 font-medium">Éditer</a>
                        <form action="{{ route('prescriptions.destroy', $prescription) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette ordonnance avec tous ses médicaments ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucune ordonnance trouvée</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $prescriptions->links() }}
</div>
@endsection


