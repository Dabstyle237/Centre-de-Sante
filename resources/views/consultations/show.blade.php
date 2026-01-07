@extends('layouts.app')

@section('title', 'Détails de la Consultation')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Consultation du
    {{ optional($consultation->consulted_at)->format('d/m/Y H:i') ?? '-' }}
</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-4xl">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Patient</h3>
            <p class="text-lg text-gray-800">{{ optional($consultation->patient)->name ?? '-' }}</p>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Médecin</h3>
            <p class="text-lg text-gray-800">{{ optional($consultation->doctor)->name ?? '-' }}</p>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Rendez-vous</h3>
            <p class="text-lg text-gray-800">
                @if($consultation->appointment)
                    {{ optional($consultation->appointment->appointment_at)->format('d/m/Y H:i') }}
                @else
                    -
                @endif
            </p>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Poids</h3>
                <p class="text-lg text-gray-800">{{ $consultation->weight ? $consultation->weight.' kg' : '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Tension</h3>
                <p class="text-lg text-gray-800">{{ $consultation->blood_pressure ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Température</h3>
                <p class="text-lg text-gray-800">{{ $consultation->temperature ? $consultation->temperature.' °C' : '-' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Diagnostic</h3>
            <p class="text-gray-800 whitespace-pre-line">{{ $consultation->diagnosis ?? '-' }}</p>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Observations</h3>
            <p class="text-gray-800 whitespace-pre-line">{{ $consultation->observations ?? '-' }}</p>
        </div>
    </div>

    <div class="mb-6">
        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Traitement proposé</h3>
        <p class="text-gray-800 whitespace-pre-line">{{ $consultation->treatment ?? '-' }}</p>
    </div>

    <div class="mb-6">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-semibold text-gray-800">Ordonnances</h3>
            <a href="{{ route('prescriptions.create', ['consultation_id' => $consultation->id]) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                + Ajouter une ordonnance
            </a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700">Médicament</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700">Dosage</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700">Durée</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultation->prescriptions as $prescription)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ optional($prescription->medication)->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $prescription->dosage }}</td>
                        <td class="px-4 py-2">{{ $prescription->duration ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-center text-gray-500">Aucune ordonnance pour cette consultation</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mb-6">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-semibold text-gray-800">Examens / Analyses</h3>
            <a href="{{ route('exams.create', ['consultation_id' => $consultation->id]) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                + Ajouter un examen
            </a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700">Type</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700">Date</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700">Résultat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultation->exams as $exam)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $exam->type }}</td>
                        <td class="px-4 py-2">{{ optional($exam->exam_date)->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-2">{{ \Illuminate\Support\Str::limit($exam->result ?? '-', 50) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-center text-gray-500">Aucun examen pour cette consultation</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex gap-2 mt-6">
        <a href="{{ route('consultations.edit', $consultation) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
        <a href="{{ route('consultations.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Retour</a>
    </div>
</div>
@endsection


