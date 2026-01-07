@extends('layouts.app')

@section('title', 'Modifier le Rendez-vous')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Modifier le Rendez-vous</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form action="{{ route('appointments.update', $appointment) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="patient_id">Patient *</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('patient_id') border-red-500 @enderror" id="patient_id" name="patient_id" required>
                <option value="">Sélectionner un patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                @endforeach
            </select>
            @error('patient_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="doctor_id">Médecin *</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('doctor_id') border-red-500 @enderror" id="doctor_id" name="doctor_id" required>
                <option value="">Sélectionner un médecin</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                @endforeach
            </select>
            @error('doctor_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="appointment_at">Date et Heure *</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('appointment_at') border-red-500 @enderror" id="appointment_at" type="datetime-local" name="appointment_at" value="{{ old('appointment_at', $appointment->appointment_at) }}" required>
            @error('appointment_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="type">Type de rendez-vous</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('type') border-red-500 @enderror" id="type" name="type">
                <option value="">-- Choisir --</option>
                <option value="consultation" {{ old('type', $appointment->type) == 'consultation' ? 'selected' : '' }}>Consultation</option>
                <option value="control" {{ old('type', $appointment->type) == 'control' ? 'selected' : '' }}>Contrôle</option>
                <option value="emergency" {{ old('type', $appointment->type) == 'emergency' ? 'selected' : '' }}>Urgence</option>
            </select>
            @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="reason">Motif</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded @error('reason') border-red-500 @enderror" id="reason" name="reason">{{ old('reason', $appointment->reason) }}</textarea>
            @error('reason') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="status">Status *</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('status') border-red-500 @enderror" id="status" name="status" required>
                <option value="scheduled" {{ old('status', $appointment->status) == 'scheduled' ? 'selected' : '' }}>Programmé</option>
                <option value="completed" {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>Complété</option>
                <option value="cancelled" {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>Annulé</option>
            </select>
            @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Mettre à jour</button>
            <a href="{{ route('appointments.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>
@endsection

