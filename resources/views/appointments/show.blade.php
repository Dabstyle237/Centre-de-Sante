@extends('layouts.app')

@section('title', 'Détails du Rendez-vous')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Détails du Rendez-vous</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <div class="mb-4">
        <span class="font-bold text-gray-700">Patient:</span>
        <p class="text-gray-600">{{ $appointment->patient->name }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Médecin:</span>
        <p class="text-gray-600">{{ $appointment->doctor->name }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Date et Heure:</span>
        <p class="text-gray-600">
            {{ $appointment->appointment_at?->format('d/m/Y H:i') }}
        </p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Type:</span>
        <p class="text-gray-600">{{ $appointment->type ?? '-' }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Motif:</span>
        <p class="text-gray-600">{{ $appointment->reason ?? '-' }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Status:</span>
        <p class="text-gray-600">
                <span class="px-2 py-1 text-xs font-semibold rounded-full 
            @if($appointment->status == 'scheduled') bg-blue-100 text-blue-800 
            @elseif($appointment->status == 'completed') bg-green-100 text-green-800 
            @else bg-red-100 text-red-800 @endif">
                {{ $appointment->status }}
            </span>
        </p>
    </div>

    <div class="flex gap-2 mt-6">
        <a href="{{ route('appointments.edit', $appointment) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
        <a href="{{ route('appointments.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Retour</a>
    </div>
</div>
@endsection
