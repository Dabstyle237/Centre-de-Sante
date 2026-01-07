@extends('layouts.app')

@section('title', 'Modifier l\'Examen')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Modifier l'examen</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <form action="{{ route('exams.update', $exam) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="consultation_id">Consultation *</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('consultation_id') border-red-500 @enderror" id="consultation_id" name="consultation_id" required>
                <option value="">Sélectionner une consultation</option>
                @foreach($consultations as $consultation)
                    <option value="{{ $consultation->id }}" {{ old('consultation_id', $exam->consultation_id) == $consultation->id ? 'selected' : '' }}>
                        {{ optional($consultation->consulted_at)->format('d/m/Y H:i') ?? 'N/A' }} -
                        {{ optional($consultation->patient)->name }}
                    </option>
                @endforeach
            </select>
            @error('consultation_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="type">Type d'examen *</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('type') border-red-500 @enderror" id="type" type="text" name="type" value="{{ old('type', $exam->type) }}" required>
            @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="exam_date">Date de l'examen</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('exam_date') border-red-500 @enderror" id="exam_date" type="date" name="exam_date" value="{{ old('exam_date', optional($exam->exam_date)->format('Y-m-d')) }}">
            @error('exam_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2" for="result">Résultat</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded @error('result') border-red-500 @enderror" id="result" name="result" rows="4">{{ old('result', $exam->result) }}</textarea>
            @error('result') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Mettre à jour</button>
            <a href="{{ route('exams.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>
@endsection


