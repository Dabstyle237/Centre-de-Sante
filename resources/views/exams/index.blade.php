@extends('layouts.app')

@section('title', 'Examens / Analyses')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Examens / Analyses</h1>
    <a href="{{ route('exams.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Nouvel examen
    </a>
</div>

<form class="mb-6">
    <div class="flex gap-2">
        <input name="search" value="{{ $q ?? '' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Rechercher par type ou patient...">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Rechercher
        </button>
    </div>
</form>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 font-semibold text-gray-700">Date</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Patient</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Type</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Résultat</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($exams as $exam)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-3">{{ optional($exam->exam_date)->format('d/m/Y') ?? '-' }}</td>
                    <td class="px-6 py-3">{{ optional(optional($exam->consultation)->patient)->name ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $exam->type }}</td>
                    <td class="px-6 py-3">{{ \Illuminate\Support\Str::limit($exam->result ?? '-', 40) }}</td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('exams.show', $exam) }}" class="text-blue-600 hover:text-blue-800 font-medium">Voir</a>
                        <a href="{{ route('exams.edit', $exam) }}" class="text-green-600 hover:text-green-800 font-medium">Éditer</a>
                        <form action="{{ route('exams.destroy', $exam) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucun examen trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $exams->links() }}
</div>
@endsection


