@extends('layouts.app')

@section('title', 'Détails de la Facture')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Facture #{{ $invoice->id }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-4xl">
    <!-- En-tête facture -->
    <div class="mb-6 border-b pb-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <span class="font-bold text-gray-700">Patient:</span>
                <p class="text-gray-600 text-lg">{{ $invoice->patient->name }}</p>
            </div>
            <div class="text-right">
                <span class="font-bold text-gray-700">Date d'Émission:</span>
                <p class="text-gray-600">{{ \Carbon\Carbon::parse($invoice->issued_at)->format('d/m/Y') }}</p>
                @if($invoice->due_date)
                <span class="font-bold text-gray-700">Date d'échéance:</span>
                <p class="text-gray-600">{{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Articles de la facture -->
    <div class="mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Détails des services</h3>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left">Description</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Quantité</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Prix unitaire</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoice->items as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 px-4 py-2">{{ $item->description }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $item->quantity }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                            <td class="border border-gray-300 px-4 py-2 text-right font-semibold">{{ number_format($item->total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border border-gray-300 px-4 py-2 text-center text-gray-500">Aucun article</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Résumé financier -->
    <div class="mb-6 bg-gray-50 p-4 rounded">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <span class="font-bold text-gray-700">Sous-total:</span>
                <p class="text-gray-600 text-lg">{{ number_format($invoice->items->sum('total'), 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <span class="font-bold text-gray-700">Taxe:</span>
                <p class="text-gray-600 text-lg">{{ number_format($invoice->tax, 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <span class="font-bold text-gray-700">Total:</span>
                <p class="text-blue-600 text-2xl font-bold">{{ number_format($invoice->total_amount, 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <span class="font-bold text-gray-700">Reste à payer:</span>
                <p class="text-red-600 text-2xl font-bold">{{ number_format($invoice->getRemainingAmount(), 0, ',', ' ') }} FCFA</p>
            </div>
        </div>
    </div>

    <!-- Paiements existants -->
    @if($invoice->payments->count() > 0)
        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Historique des paiements ({{ $invoice->payments->count() }})</h3>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 px-4 py-2 text-left">Date</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Montant</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Méthode</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Référence</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->payments as $payment)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 px-4 py-2">{{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y H:i') }}</td>
                                <td class="border border-gray-300 px-4 py-2 font-semibold">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $payment->method ?? '-' }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $payment->reference ?? '-' }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($payment->status == 'completed') bg-green-100 text-green-800 
                                    @elseif($payment->status == 'pending') bg-yellow-100 text-yellow-800 
                                    @else bg-red-100 text-red-800 @endif">
                                        {{ $payment->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-right">
                <span class="font-semibold text-gray-700">Total payé: </span>
                <span class="text-green-600 font-bold text-lg">{{ number_format($invoice->getPaidAmount(), 0, ',', ' ') }} FCFA</span>
            </div>
        </div>
    @endif

    <!-- Status et paiement -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <span class="font-bold text-gray-700">Status de paiement:</span>
            <p class="text-gray-600">
                <span class="px-3 py-1 text-sm font-semibold rounded-full 
                @if($invoice->payment_status == 'paid') bg-green-100 text-green-800 
                @elseif($invoice->payment_status == 'partial') bg-yellow-100 text-yellow-800 
                @else bg-red-100 text-red-800 @endif">
                    {{ $invoice->payment_status == 'paid' ? 'Payé' : ($invoice->payment_status == 'partial' ? 'Partiel' : 'En attente') }}
                </span>
            </p>
        </div>
        @if($invoice->payment_method)
        <div>
            <span class="font-bold text-gray-700">Mode de paiement:</span>
            <p class="text-gray-600">
                @php($method = $invoice->payment_method)
                {{ $method === 'cash' ? 'Espèces' : ($method === 'mobile_money' ? 'Mobile Money' : ($method === 'insurance' ? 'Assurance' : ($method === 'card' ? 'Carte bancaire' : '-'))) }}
            </p>
        </div>
        @endif
    </div>

    @if($invoice->payment_reference)
        <div class="mb-6">
            <span class="font-bold text-gray-700">Référence paiement:</span>
            <p class="text-gray-600">{{ $invoice->payment_reference }}</p>
        </div>
    @endif

    <div class="flex flex-wrap gap-2 mt-6">
        @if(!$invoice->isFullyPaid())
            <a href="{{ route('invoices.payment.create', $invoice) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                💳 Enregistrer un paiement
            </a>
        @endif
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            🖨️ Imprimer la facture
        </button>
        <a href="{{ route('invoices.edit', $invoice) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
            ✏️ Modifier
        </a>
        <a href="{{ route('invoices.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
            ↩️ Retour
        </a>
    </div>
</div>

<!-- Style pour impression -->
<style media="print">
    .no-print {
        display: none !important;
    }
    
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
    }
</style>
@endsection
