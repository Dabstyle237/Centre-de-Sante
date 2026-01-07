@extends('layouts.app')

@section('title', 'Éditer Patient')

@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Éditer le patient</h1>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="POST" action="{{ route('patients.update', $patient) }}">
            @csrf @method('PUT')
            
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-semibold mb-2">Nom complet *</label>
                <input type="text" name="name" id="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $patient->name }}" required>
                @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="dob" class="block text-gray-700 font-semibold mb-2">Date de naissance</label>
                <input type="date" name="dob" id="dob" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="{{ old('dob', $patient->dob) }}">
                @error('dob') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 font-semibold mb-2">Téléphone</label>
                <input type="tel" name="phone" id="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $patient->phone ?? '' }}">
                @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div class="mb-4">
                <label for="sexe" class="block text-gray-700 font-semibold mb-2">Sexe</label>
                <select name="sexe" id="sexe" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">-- Choisir --</option>
                    <option value="Homme" {{ (old('sexe') ?? $patient->sexe) == 'Homme' ? 'selected' : '' }}>Homme</option>
                    <option value="Femme" {{ (old('sexe') ?? $patient->sexe) == 'Femme' ? 'selected' : '' }}>Femme</option>
                    <option value="Autre" {{ (old('sexe') ?? $patient->sexe) == 'Autre' ? 'selected' : '' }}>Autre</option>
                </select>
                @error('sexe') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="marital_status" class="block text-gray-700 font-semibold mb-2">Situation matrimoniale</label>
                <select name="marital_status" id="marital_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">-- Choisir --</option>
                    <option value="Célibataire" {{ (old('marital_status') ?? $patient->marital_status) == 'Célibataire' ? 'selected' : '' }}>Célibataire</option>
                    <option value="Marié(e)" {{ (old('marital_status') ?? $patient->marital_status) == 'Marié(e)' ? 'selected' : '' }}>Marié(e)</option>
                    <option value="Divorcé(e)" {{ (old('marital_status') ?? $patient->marital_status) == 'Divorcé(e)' ? 'selected' : '' }}>Divorcé(e)</option>
                    <option value="Veuf/Veuve" {{ (old('marital_status') ?? $patient->marital_status) == 'Veuf/Veuve' ? 'selected' : '' }}>Veuf/Veuve</option>
                </select>
                @error('marital_status') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="emergency_contact_name" class="block text-gray-700 font-semibold mb-2">Personne à contacter (nom)</label>
                <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="{{ old('emergency_contact_name') ?? $patient->emergency_contact_name }}">
                @error('emergency_contact_name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="emergency_contact_phone" class="block text-gray-700 font-semibold mb-2">Personne à contacter (téléphone)</label>
                <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="{{ old('emergency_contact_phone') ?? $patient->emergency_contact_phone }}">
                @error('emergency_contact_phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div class="mb-6">
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" name="email" id="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $patient->email ?? '' }}">
                @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="address" class="block text-gray-700 font-semibold mb-2">Adresse</label>
                <textarea name="address" id="address" class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ old('address', $patient->address) }}</textarea>
                @error('address') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="blood_group" class="block text-gray-700 font-semibold mb-2">Groupe sanguin</label>
                    <input type="text" name="blood_group" id="blood_group" placeholder="A+, O-, ..." class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="{{ old('blood_group', $patient->blood_group) }}">
                    @error('blood_group') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="medical_record_number" class="block text-gray-700 font-semibold mb-2">N° dossier médical</label>
                    <input type="text" name="medical_record_number" id="medical_record_number" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="{{ old('medical_record_number', $patient->medical_record_number) }}">
                    @error('medical_record_number') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="medical_history" class="block text-gray-700 font-semibold mb-2">Antécédents médicaux</label>
                <textarea name="medical_history" id="medical_history" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Diabète, hypertension, maladies chroniques...">{{ old('medical_history', $patient->medical_history) }}</textarea>
                @error('medical_history') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="allergies" class="block text-gray-700 font-semibold mb-2">Allergies</label>
                <textarea name="allergies" id="allergies" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Médicaments, aliments, etc.">{{ old('allergies', $patient->allergies) }}</textarea>
                @error('allergies') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Sauvegarder
                </button>
                <a href="{{ route('patients.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
