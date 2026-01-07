@extends('layouts.app')

@section('title', $patient->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ $patient->name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('patients.edit', $patient) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Éditer
            </a>
            <a href="{{ route('patients.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 transition">
                Retour
            </a>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Email</h3>
                <p class="text-lg text-gray-800">{{ $patient->email ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Téléphone</h3>
                <p class="text-lg text-gray-800">{{ $patient->phone ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Adresse</h3>
                <p class="text-lg text-gray-800">{{ $patient->address ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Date de naissance</h3>
                <p class="text-lg text-gray-800">{{ $patient->dob ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Sexe</h3>
                <p class="text-lg text-gray-800">{{ $patient->sexe ?? ($patient->gender ?? '-') }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Situation matrimoniale</h3>
                <p class="text-lg text-gray-800">{{ $patient->marital_status ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Contact d'urgence</h3>
                <p class="text-lg text-gray-800">{{ $patient->emergency_contact_name ?? '-' }} <br> {{ $patient->emergency_contact_phone ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">N° dossier médical</h3>
                <p class="text-lg text-gray-800">{{ $patient->medical_record_number ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Groupe sanguin</h3>
                <p class="text-lg text-gray-800">{{ $patient->blood_group ?? '-' }}</p>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Antécédents médicaux</h3>
                <p class="text-lg text-gray-800 whitespace-pre-line">{{ $patient->medical_history ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Allergies</h3>
                <p class="text-lg text-gray-800 whitespace-pre-line">{{ $patient->allergies ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
