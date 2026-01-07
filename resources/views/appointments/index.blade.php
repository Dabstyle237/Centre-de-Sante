@extends('layouts.app')

@section('title', 'Liste des Rendez-vous')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-800">Rendez-vous</h1>
    <a href="{{ route('appointments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Ajouter un Rendez-vous
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-bold">Patient</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Médecin</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Date</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Heure</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Type</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Status</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appointment)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ optional($appointment->patient)->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ optional($appointment->doctor)->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $appointment->appointment_at?->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">{{ $appointment->appointment_at?->format('H:i') }}</td>
                    <td class="px-6 py-4">{{ $appointment->type ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                        @if($appointment->status == 'scheduled') bg-blue-100 text-blue-800 
                        @elseif($appointment->status == 'completed') bg-green-100 text-green-800 
                        @else bg-red-100 text-red-800 @endif">
                            {{ $appointment->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('appointments.show', $appointment) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                        <a href="{{ route('appointments.edit', $appointment) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                        <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucun rendez-vous trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
