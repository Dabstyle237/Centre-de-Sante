@extends('layouts.app')

@section('title', 'Modifier le Paiement')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Modifier le paiement</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <form action="{{ route('payments.update', $payment) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="invoice_id">Facture *</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('invoice_id') border-red-500 @enderror" id="invoice_id" name="invoice_id" required>
                <option value="">Sélectionner une facture</option>
                @foreach($invoices as $invoice)
                    <option value="{{ $invoice->id }}" {{ old('invoice_id', $payment->invoice_id) == $invoice->id ? 'selected' : '' }}>
                        #{{ $invoice->id }} - {{ optional($invoice->patient)->name }} - {{ number_format($invoice->total, 0, ',', ' ') }} FCFA
                    </option>
                @endforeach
            </select>
            @error('invoice_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="amount">Montant payé *</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('amount') border-red-500 @enderror" id="amount" type="number" step="0.01" name="amount" value="{{ old('amount', $payment->amount) }}" required>
                @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="paid_at">Date de paiement</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('paid_at') border-red-500 @enderror" id="paid_at" type="datetime-local" name="paid_at" value="{{ old('paid_at', optional($payment->paid_at)->format('Y-m-d\TH:i')) }}">
                @error('paid_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="method">Mode de paiement</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded @error('method') border-red-500 @enderror" id="method" name="method">
                    <option value="">-- Choisir --</option>
                    <option value="cash" {{ old('method', $payment->method) == 'cash' ? 'selected' : '' }}>Espèces</option>
                    <option value="mobile_money" {{ old('method', $payment->method) == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                    <option value="insurance" {{ old('method', $payment->method) == 'insurance' ? 'selected' : '' }}>Assurance</option>
                    <option value="card" {{ old('method', $payment->method) == 'card' ? 'selected' : '' }}>Carte bancaire</option>
                </select>
                @error('method') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="status">Statut *</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded @error('status') border-red-500 @enderror" id="status" name="status" required>
                    <option value="partial" {{ old('status', $payment->status) == 'partial' ? 'selected' : '' }}>Partiel</option>
                    <option value="completed" {{ old('status', $payment->status) == 'completed' ? 'selected' : '' }}>Complet</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="reference">Référence paiement</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('reference') border-red-500 @enderror" id="reference" type="text" name="reference" value="{{ old('reference', $payment->reference) }}">
            @error('reference') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Mettre à jour</button>
            <a href="{{ route('payments.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>
@endsection


