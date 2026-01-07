@extends('layouts.app')

@section('title', 'Modifier le Médecin')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Modifier {{ $doctor->name }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form action="{{ route('doctors.update', $doctor) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="name">Nom *</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('name') border-red-500 @enderror" id="name" type="text" name="name" value="{{ old('name', $doctor->name) }}" required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="code">Matricule / Code</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('code') border-red-500 @enderror" id="code" type="text" name="code" value="{{ old('code', $doctor->code) }}">
            @error('code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="specialty">Spécialité</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('specialty') border-red-500 @enderror" id="specialty" type="text" name="specialty" value="{{ old('specialty', $doctor->specialty) }}">
            @error('specialty') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="phone">Téléphone</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('phone') border-red-500 @enderror" id="phone" type="text" name="phone" value="{{ old('phone', $doctor->phone) }}">
            @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="email">Email</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('email') border-red-500 @enderror" id="email" type="email" name="email" value="{{ old('email', $doctor->email) }}">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="availability">Disponibilité (jours / heures)</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('availability') border-red-500 @enderror" id="availability" type="text" name="availability" value="{{ old('availability', $doctor->availability) }}" placeholder="Lun-Ven 8h-16h">
            @error('availability') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="room">Salle / Bureau</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('room') border-red-500 @enderror" id="room" type="text" name="room" value="{{ old('room', $doctor->room) }}">
                @error('room') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="status">Statut</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded @error('status') border-red-500 @enderror" id="status" name="status">
                    <option value="">-- Choisir --</option>
                    <option value="active" {{ old('status', $doctor->status) == 'active' ? 'selected' : '' }}>Actif</option>
                    <option value="on_leave" {{ old('status', $doctor->status) == 'on_leave' ? 'selected' : '' }}>En congé</option>
                    <option value="inactive" {{ old('status', $doctor->status) == 'inactive' ? 'selected' : '' }}>Inactif</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Mettre à jour</button>
            <a href="{{ route('doctors.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>
@endsection
