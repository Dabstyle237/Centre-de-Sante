@extends('layouts.app')

@section('title', 'Modifier la Consultation')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Modifier la consultation</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <form action="{{ route('consultations.update', $consultation) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="patient_id">Patient *</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded @error('patient_id') border-red-500 @enderror" id="patient_id" name="patient_id" required>
                    <option value="">Sélectionner un patient</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id', $consultation->patient_id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2" for="doctor_id">Médecin *</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded @error('doctor_id') border-red-500 @enderror" id="doctor_id" name="doctor_id" required>
                    <option value="">Sélectionner un médecin</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('doctor_id', $consultation->doctor_id) == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="appointment_id">Rendez-vous associé</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('appointment_id') border-red-500 @enderror" id="appointment_id" name="appointment_id">
                <option value="">Aucun</option>
                @foreach($appointments as $appointment)
                    <option value="{{ $appointment->id }}" {{ old('appointment_id', $consultation->appointment_id) == $appointment->id ? 'selected' : '' }}>
                        {{ optional($appointment->appointment_at)->format('d/m/Y H:i') }} -
                        {{ optional($appointment->patient)->name }} / {{ optional($appointment->doctor)->name }}
                    </option>
                @endforeach
            </select>
            @error('appointment_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="consulted_at">Date de consultation</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('consulted_at') border-red-500 @enderror" id="consulted_at" type="datetime-local" name="consulted_at" value="{{ old('consulted_at', optional($consultation->consulted_at)->format('Y-m-d\TH:i')) }}">
            @error('consulted_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="diagnosis">Diagnostic</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded @error('diagnosis') border-red-500 @enderror" id="diagnosis" name="diagnosis" rows="3">{{ old('diagnosis', $consultation->diagnosis) }}</textarea>
            @error('diagnosis') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="observations">Observations</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded @error('observations') border-red-500 @enderror" id="observations" name="observations" rows="3">{{ old('observations', $consultation->observations) }}</textarea>
            @error('observations') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="treatment">Traitement proposé</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded @error('treatment') border-red-500 @enderror" id="treatment" name="treatment" rows="3">{{ old('treatment', $consultation->treatment) }}</textarea>
            @error('treatment') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="weight">Poids (kg)</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('weight') border-red-500 @enderror" id="weight" type="number" step="0.1" name="weight" value="{{ old('weight', $consultation->weight) }}">
                @error('weight') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="blood_pressure">Tension (mmHg)</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('blood_pressure') border-red-500 @enderror" id="blood_pressure" type="text" name="blood_pressure" value="{{ old('blood_pressure', $consultation->blood_pressure) }}" placeholder="120/80">
                @error('blood_pressure') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="temperature">Température (°C)</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('temperature') border-red-500 @enderror" id="temperature" type="number" step="0.1" name="temperature" value="{{ old('temperature', $consultation->temperature) }}">
                @error('temperature') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Mettre à jour</button>
            <a href="{{ route('consultations.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>
@endsection


