@extends('layouts.app')

@section('title', 'Nouveau Paiement')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Nouveau paiement</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-4xl">
    <form action="{{ route('payments.store') }}" method="POST">
        @csrf

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2" for="invoice_id">Facture *</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('invoice_id') border-red-500 @enderror" id="invoice_id" name="invoice_id" required onchange="updateInvoiceInfo()">
                <option value="">Sélectionner une facture</option>
                @foreach($invoices as $invoice)
                    <option value="{{ $invoice->id }}" 
                            data-total="{{ $invoice->total_amount }}"
                            data-paid="{{ $invoice->getPaidAmount() }}"
                            data-patient="{{ optional($invoice->patient)->name }}"
                            {{ old('invoice_id', $invoiceId) == $invoice->id ? 'selected' : '' }}>
                        #{{ $invoice->id }} - {{ optional($invoice->patient)->name }} - {{ number_format($invoice->total_amount, 0, ',', ' ') }} FCFA
                    </option>
                @endforeach
            </select>
            @error('invoice_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Informations de la facture -->
        <div id="invoice-info" class="mb-6 bg-blue-50 p-4 rounded hidden">
            <h3 class="text-lg font-bold text-gray-800 mb-3">Détails de la facture</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <span class="font-bold text-gray-700">Patient:</span>
                    <p class="text-gray-600" id="patient-name">-</p>
                </div>
                <div>
                    <span class="font-bold text-gray-700">Total facture:</span>
                    <p class="text-gray-600" id="invoice-total">-</p>
                </div>
                <div>
                    <span class="font-bold text-gray-700">Déjà payé:</span>
                    <p class="text-green-600 font-semibold" id="already-paid">-</p>
                </div>
            </div>
            <div class="mt-3">
                <span class="font-bold text-gray-700">Reste à payer:</span>
                <span class="text-red-600 font-bold text-xl" id="remaining-amount">-</span>
            </div>
        </div>

        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="amount">Montant payé *</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('amount') border-red-500 @enderror" id="amount" type="number" step="0.01" name="amount" value="{{ old('amount') }}" required>
                @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="paid_at">Date de paiement</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('paid_at') border-red-500 @enderror" id="paid_at" type="datetime-local" name="paid_at" value="{{ old('paid_at') }}">
                @error('paid_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="method">Mode de paiement</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded @error('method') border-red-500 @enderror" id="method" name="method">
                    <option value="">-- Choisir --</option>
                    <option value="cash" {{ old('method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                    <option value="mobile_money" {{ old('method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                    <option value="insurance" {{ old('method') == 'insurance' ? 'selected' : '' }}>Assurance</option>
                    <option value="card" {{ old('method') == 'card' ? 'selected' : '' }}>Carte bancaire</option>
                </select>
                @error('method') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="status">Statut *</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded @error('status') border-red-500 @enderror" id="status" name="status" required>
                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Complet</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2" for="reference">Référence paiement</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('reference') border-red-500 @enderror" id="reference" type="text" name="reference" value="{{ old('reference') }}" placeholder="Numéro de transaction, chèque, etc.">
            @error('reference') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Enregistrer le paiement</button>
            <a href="{{ route('payments.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>

<script>
function updateInvoiceInfo() {
    const select = document.getElementById('invoice_id');
    const infoDiv = document.getElementById('invoice-info');
    const selectedOption = select.options[select.selectedIndex];
    
    if (select.value) {
        const total = parseFloat(selectedOption.dataset.total);
        const paid = parseFloat(selectedOption.dataset.paid);
        const patient = selectedOption.dataset.patient;
        const remaining = total - paid;
        
        document.getElementById('patient-name').textContent = patient;
        document.getElementById('invoice-total').textContent = total.toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('already-paid').textContent = paid.toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('remaining-amount').textContent = remaining.toLocaleString('fr-FR') + ' FCFA';
        
        infoDiv.classList.remove('hidden');
        
        // Définir le montant maximum
        document.getElementById('amount').max = remaining;
        document.getElementById('amount').placeholder = 'Maximum: ' + remaining.toLocaleString('fr-FR') + ' FCFA';
    } else {
        infoDiv.classList.add('hidden');
    }
}

// Initialiser au chargement
document.addEventListener('DOMContentLoaded', function() {
    updateInvoiceInfo();
    
    // Pré-remplir si une facture est sélectionnée
    const invoiceId = '{{ $invoiceId ?? '' }}';
    if (invoiceId) {
        updateInvoiceInfo();
    }
});
</script>
@endsection


