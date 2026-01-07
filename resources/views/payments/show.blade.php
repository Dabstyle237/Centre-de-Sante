@extends('layouts.app')

@section('title', 'Détails du Paiement')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Paiement</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <div class="mb-4">
        <span class="font-bold text-gray-700">Facture:</span>
        <p class="text-gray-600">
            #{{ $payment->invoice_id }}
            - {{ optional(optional($payment->invoice)->patient)->name ?? '-' }}
        </p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Montant:</span>
        <p class="text-gray-600">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Date de paiement:</span>
        <p class="text-gray-600">{{ optional($payment->paid_at)->format('d/m/Y H:i') ?? '-' }}</p>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <span class="font-bold text-gray-700">Mode de paiement:</span>
            <p class="text-gray-600">
                @php($method = $payment->method)
                {{ $method === 'cash' ? 'Espèces' : ($method === 'mobile_money' ? 'Mobile Money' : ($method === 'insurance' ? 'Assurance' : ($method === 'card' ? 'Carte bancaire' : '-'))) }}
            </p>
        </div>
        <div>
            <span class="font-bold text-gray-700">Statut:</span>
            <p class="text-gray-600">
                {{ $payment->status === 'completed' ? 'Complet' : ($payment->status === 'partial' ? 'Partiel' : $payment->status) }}
            </p>
        </div>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Référence paiement:</span>
        <p class="text-gray-600">{{ $payment->reference ?? '-' }}</p>
    </div>

    <div class="flex gap-2 mt-6">
        <a href="{{ route('payments.edit', $payment) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
        <a href="{{ route('payments.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Retour</a>
    </div>
</div>
@endsection


