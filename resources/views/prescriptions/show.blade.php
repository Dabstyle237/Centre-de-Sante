@extends('layouts.app')

@section('title', 'Détails de l\'Ordonnance')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Ordonnance #{{ $prescription->id }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-4xl">
    <!-- En-tête ordonnance -->
    <div class="mb-6 border-b pb-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <span class="font-bold text-gray-700">Patient:</span>
                <p class="text-gray-600 text-lg">{{ optional(optional($prescription->consultation)->patient)->name ?? '-' }}</p>
            </div>
            <div class="text-right">
                <span class="font-bold text-gray-700">Médecin:</span>
                <p class="text-gray-600">{{ optional(optional($prescription->consultation)->doctor)->name ?? '-' }}</p>
                @if(optional($prescription->consultation)->consulted_at)
                <span class="font-bold text-gray-700">Date:</span>
                <p class="text-gray-600">{{ \Carbon\Carbon::parse($prescription->consultation->consulted_at)->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Médicaments prescrits -->
    <div class="mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Médicaments prescrits ({{ $prescription->items->count() }})</h3>
        <div class="space-y-4">
            @forelse($prescription->items as $index => $item)
                <div class="border border-gray-200 rounded-lg p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="font-bold text-gray-700">Médicament:</span>
                            <p class="text-gray-800 font-semibold">{{ optional($item->medication)->name ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="font-bold text-gray-700">Dosage:</span>
                            <p class="text-gray-600">{{ $item->dosage }}</p>
                        </div>
                    </div>
                    @if($item->duration || $item->instructions)
                        <div class="mt-3 pt-3 border-t border-gray-200">
                            @if($item->duration)
                                <div class="mb-2">
                                    <span class="font-bold text-gray-700">Durée:</span>
                                    <span class="text-gray-600 ml-2">{{ $item->duration }}</span>
                                </div>
                            @endif
                            @if($item->instructions)
                                <div>
                                    <span class="font-bold text-gray-700">Instructions:</span>
                                    <p class="text-gray-600 mt-1">{{ $item->instructions }}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center text-gray-500 py-8">
                    <p>Aucun médicament prescrit</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-wrap gap-2 mt-6">
        <button onclick="window.print()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            🖨️ Imprimer l'ordonnance
        </button>
        <a href="{{ route('prescriptions.edit', $prescription) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
            ✏️ Modifier
        </a>
        <a href="{{ route('prescriptions.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
            ↩️ Retour
        </a>
    </div>
</div>

<!-- Style pour impression -->
<style media="print">
    @media print {
        body {
            font-size: 12pt;
        }
        
        .bg-white {
            box-shadow: none !important;
            border: 1px solid #000 !important;
        }
        
        button, a {
            display: none !important;
        }
        
        .border-gray-200 {
            border-color: #000 !important;
        }
        
        .bg-gray-50 {
            background-color: #f9f9f9 !important;
        }
    }
</style>
@endsection


