@extends('layouts.app')

@section('title', 'Paiements')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Paiements</h1>
    <a href="{{ route('payments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Nouveau paiement
    </a>
</div>

<form class="mb-6">
    <div class="flex gap-2">
        <input name="search" value="{{ $q ?? '' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Rechercher par patient ou référence...">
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
                <th class="px-6 py-3 font-semibold text-gray-700">Facture</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Montant</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Mode</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Statut</th>
                <th class="px-6 py-3 font-semibold text-gray-700">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-3">{{ optional($payment->paid_at)->format('d/m/Y H:i') ?? '-' }}</td>
                    <td class="px-6 py-3">{{ optional(optional($payment->invoice)->patient)->name ?? '-' }}</td>
                    <td class="px-6 py-3">#{{ $payment->invoice_id }}</td>
                    <td class="px-6 py-3">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                    <td class="px-6 py-3">
                        @php($method = $payment->method)
                        {{ $method === 'cash' ? 'Espèces' : ($method === 'mobile_money' ? 'Mobile Money' : ($method === 'insurance' ? 'Assurance' : ($method === 'card' ? 'Carte bancaire' : '-'))) }}
                    </td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            @if($payment->status === 'completed') bg-green-100 text-green-800
                            @elseif($payment->status === 'partial') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $payment->status === 'completed' ? 'Complet' : ($payment->status === 'partial' ? 'Partiel' : $payment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('payments.show', $payment) }}" class="text-blue-600 hover:text-blue-800 font-medium">Voir</a>
                        <a href="{{ route('payments.edit', $payment) }}" class="text-green-600 hover:text-green-800 font-medium">Éditer</a>
                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">Aucun paiement trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $payments->links() }}
</div>
@endsection


