@extends('layouts.app')

@section('title', 'TABLEAU DE BORD')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-8">TABLEAU DE BORD</h1>

@if(auth()->user()->isAdmin())
    <!-- Dashboard Admin - Toutes les statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <a href="{{ route('patients.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-3xl font-bold text-blue-600 mb-2">{{ \App\Models\Patient::count() }}</div>
            <div class="text-gray-600">Patients</div>
        </a>

        <a href="{{ route('doctors.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-3xl font-bold text-green-600 mb-2">{{ \App\Models\Doctor::count() }}</div>
            <div class="text-gray-600">Médecins</div>
        </a>

        <a href="{{ route('appointments.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-3xl font-bold text-purple-600 mb-2">{{ \App\Models\Appointment::count() }}</div>
            <div class="text-gray-600">Rendez-vous</div>
        </a>

        <a href="{{ route('medications.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-3xl font-bold text-orange-600 mb-2">{{ \App\Models\Medication::count() }}</div>
            <div class="text-gray-600">Médicaments</div>
        </a>

        <a href="{{ route('invoices.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-3xl font-bold text-red-600 mb-2">{{ \App\Models\Invoice::count() }}</div>
            <div class="text-gray-600">Factures</div>
        </a>
    </div>
@else
    <!-- Dashboard Employé - Uniquement Patients, Rendez-vous, Consultations -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('patients.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-3xl font-bold text-blue-600 mb-2">{{ \App\Models\Patient::count() }}</div>
            <div class="text-gray-600">Patients</div>
        </a>

        <a href="{{ route('appointments.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-3xl font-bold text-purple-600 mb-2">{{ \App\Models\Appointment::count() }}</div>
            <div class="text-gray-600">Rendez-vous</div>
        </a>

        <a href="{{ route('consultations.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-3xl font-bold text-green-600 mb-2">{{ \App\Models\Consultation::count() }}</div>
            <div class="text-gray-600">Consultations</div>
        </a>
    </div>
@endif

<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Rendez-vous Récents</h2>
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-4 py-2 text-left text-sm font-bold">Patient</th>
                <th class="px-4 py-2 text-left text-sm font-bold">Médecin</th>
                <th class="px-4 py-2 text-left text-sm font-bold">Date</th>
                <th class="px-4 py-2 text-left text-sm font-bold">Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $recentAppointments = \App\Models\Appointment::with(['patient','doctor'])->latest()->take(5)->get();
            @endphp
            @forelse($recentAppointments as $appointment)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ optional($appointment->patient)->name ?? '-' }}</td>
                    <td class="px-4 py-2">{{ optional($appointment->doctor)->name ?? '-' }}</td>
                    <td class="px-4 py-2">{{ optional($appointment->appointment_at)->format('d/m/Y H:i') ?? '-' }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                        @if($appointment->status == 'scheduled') bg-blue-100 text-blue-800 
                        @elseif($appointment->status == 'completed') bg-green-100 text-green-800 
                        @else bg-red-100 text-red-800 @endif">
                            {{ $appointment->status ?? '-' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">Aucun rendez-vous</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
