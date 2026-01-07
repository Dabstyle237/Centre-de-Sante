@extends('layouts.app')

@section('title', 'Détails du Médecin')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">{{ $doctor->name }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <div class="mb-4">
        <span class="font-bold text-gray-700">Matricule / Code:</span>
        <p class="text-gray-600">{{ $doctor->code ?? '-' }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Spécialité:</span>
        <p class="text-gray-600">{{ $doctor->specialty ?? '-' }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Email:</span>
        <p class="text-gray-600">{{ $doctor->email ?? '-' }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Téléphone:</span>
        <p class="text-gray-600">{{ $doctor->phone ?? '-' }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Disponibilité:</span>
        <p class="text-gray-600">{{ $doctor->availability ?? '-' }}</p>
    </div>

    <div class="mb-4 flex gap-6">
        <div>
            <span class="font-bold text-gray-700">Salle / Bureau:</span>
            <p class="text-gray-600">{{ $doctor->room ?? '-' }}</p>
        </div>
        <div>
            <span class="font-bold text-gray-700">Statut:</span>
            <p class="text-gray-600">
                @if($doctor->status)
                    {{ $doctor->status === 'active' ? 'Actif' : ($doctor->status === 'on_leave' ? 'En congé' : 'Inactif') }}
                @else
                    -
                @endif
            </p>
        </div>
    </div>

    <div class="flex gap-2 mt-6">
        <a href="{{ route('doctors.edit', $doctor) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
        <a href="{{ route('doctors.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Retour</a>
    </div>
</div>
@endsection
