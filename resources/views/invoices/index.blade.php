@extends('layouts.app')

@section('title', 'Liste des Factures')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-800">Factures</h1>
    <a href="{{ route('invoices.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Ajouter une Facture
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-bold">Patient</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Total</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Status</th>
                <th class="px-6 py-3 text-left text-sm font-bold">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ optional($invoice->patient)->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ number_format($invoice->total, 0, ',', ' ') }} FCFA</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                        @if($invoice->status == 'paid') bg-green-100 text-green-800 
                        @else bg-red-100 text-red-800 @endif">
                            {{ $invoice->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                        <a href="{{ route('invoices.edit', $invoice) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucune facture trouvée</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
