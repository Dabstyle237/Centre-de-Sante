@extends('layouts.app')

@section('title', 'Patients')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Patients</h1>
    <a href="{{ route('patients.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Nouveau patient
    </a>
</div>

<form class="mb-6">
    <div class="flex gap-2">
        <input name="search" value="{{ $q ?? '' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Rechercher un patient...">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Rechercher
        </button>
    </div>
</form>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 font-semibold text-gray-700">Nom</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Téléphone</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Email</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Sexe</th>
                <th class="px-6 py-3 font-semibold text-gray-700">N° Dossier</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Groupe sanguin</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Situation</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Contact d'urgence</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patients as $p)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-3 font-medium">{{ $p->name }}</td>
                    <td class="px-6 py-3">{{ $p->phone ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $p->email ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $p->sexe ?? ($p->gender ?? '-') }}</td>
                    <td class="px-6 py-3">{{ $p->medical_record_number ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $p->blood_group ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $p->marital_status ?? '-' }}</td>
                    <td class="px-6 py-3">{!! $p->emergency_contact_name ? e($p->emergency_contact_name) . '<br>' . e($p->emergency_contact_phone ?? '-') : '-' !!}</td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('patients.show', $p) }}" class="text-blue-600 hover:text-blue-800 font-medium">Voir</a>
                        <a href="{{ route('patients.edit', $p) }}" class="text-green-600 hover:text-green-800 font-medium">Éditer</a>
                        <form action="{{ route('patients.destroy', $p) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">Aucun patient trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $patients->links() }}
</div>

@endsection
