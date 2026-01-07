@extends('layouts.app')

@section('title', 'Détails de l\'Examen')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Examen : {{ $exam->type }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <div class="mb-4">
        <span class="font-bold text-gray-700">Patient:</span>
        <p class="text-gray-600">{{ optional(optional($exam->consultation)->patient)->name ?? '-' }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Date de l'examen:</span>
        <p class="text-gray-600">{{ optional($exam->exam_date)->format('d/m/Y') ?? '-' }}</p>
    </div>

    <div class="mb-6">
        <span class="font-bold text-gray-700">Résultat:</span>
        <p class="text-gray-600 whitespace-pre-line">{{ $exam->result ?? '-' }}</p>
    </div>

    <div class="flex gap-2 mt-6">
        <a href="{{ route('exams.edit', $exam) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
        <a href="{{ route('exams.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Retour</a>
    </div>
</div>
@endsection


