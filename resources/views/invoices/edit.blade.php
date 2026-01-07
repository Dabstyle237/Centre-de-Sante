@extends('layouts.app')

@section('title', 'Modifier la Facture')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Modifier la Facture #{{ $invoice->id }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-4xl">
    <form action="{{ route('invoices.update', $invoice) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2" for="patient_id">Patient *</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('patient_id') border-red-500 @enderror" id="patient_id" name="patient_id" required>
                <option value="">Sélectionner un patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ old('patient_id', $invoice->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                @endforeach
            </select>
            @error('patient_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Services Section -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Services et Articles</h3>
                <button type="button" onclick="addItem()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                    + Ajouter un article
                </button>
            </div>

            <div id="items-container" class="space-y-4">
                @foreach($invoice->items as $index => $item)
                    <div class="item-row border border-gray-200 rounded p-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Description *</label>
                                <input type="text" name="items[{{ $index }}][description]" class="w-full px-3 py-2 border border-gray-300 rounded" value="{{ old("items.{$index}.description", $item->description) }}" placeholder="Description du service" required>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Quantité *</label>
                                <input type="number" name="items[{{ $index }}][quantity]" class="w-full px-3 py-2 border border-gray-300 rounded" value="{{ old("items.{$index}.quantity", $item->quantity) }}" min="1" required>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Prix unitaire *</label>
                                <input type="number" name="items[{{ $index }}][unit_price]" class="w-full px-3 py-2 border border-gray-300 rounded" value="{{ old("items.{$index}.unit_price", $item->unit_price) }}" placeholder="0" step="0.01" min="0" required>
                            </div>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="mt-2 text-red-600 hover:text-red-800 text-sm">Supprimer</button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Services prédéfinis -->
        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Services Prédéfinis</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($services as $service)
                    <button type="button" onclick="addService('{{ $service->name }}', {{ $service->price }})" class="text-left p-3 border border-gray-200 rounded hover:bg-gray-50">
                        <div class="font-semibold">{{ $service->name }}</div>
                        <div class="text-sm text-gray-600">{{ number_format($service->price, 0, ',', ' ') }} FCFA</div>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Résumé -->
        <div class="mb-6 bg-gray-50 p-4 rounded">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="tax">Taxe (FCFA)</label>
                    <input type="number" name="tax" class="w-full px-4 py-2 border border-gray-300 rounded" value="{{ old('tax', $invoice->tax) }}" step="0.01" min="0">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Total</label>
                    <div class="text-2xl font-bold text-blue-600" id="total-display">{{ number_format($invoice->total_amount, 0, ',', ' ') }} FCFA</div>
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Mettre à jour la facture</button>
            <a href="{{ route('invoices.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>

<script>
let itemCount = {{ $invoice->items->count() }};

function addItem() {
    const container = document.getElementById('items-container');
    const newItem = document.createElement('div');
    newItem.className = 'item-row border border-gray-200 rounded p-4';
    newItem.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-gray-700 text-sm font-bold mb-2">Description *</label>
                <input type="text" name="items[${itemCount}][description]" class="w-full px-3 py-2 border border-gray-300 rounded" placeholder="Description du service" required>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Quantité *</label>
                <input type="number" name="items[${itemCount}][quantity]" class="w-full px-3 py-2 border border-gray-300 rounded" value="1" min="1" required>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Prix unitaire *</label>
                <input type="number" name="items[${itemCount}][unit_price]" class="w-full px-3 py-2 border border-gray-300 rounded" placeholder="0" step="0.01" min="0" required>
            </div>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="mt-2 text-red-600 hover:text-red-800 text-sm">Supprimer</button>
    `;
    container.appendChild(newItem);
    itemCount++;
    updateTotal();
}

function addService(name, price) {
    const container = document.getElementById('items-container');
    const newItem = document.createElement('div');
    newItem.className = 'item-row border border-gray-200 rounded p-4 bg-blue-50';
    newItem.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-gray-700 text-sm font-bold mb-2">Description *</label>
                <input type="text" name="items[${itemCount}][description]" class="w-full px-3 py-2 border border-gray-300 rounded" value="${name}" required>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Quantité *</label>
                <input type="number" name="items[${itemCount}][quantity]" class="w-full px-3 py-2 border border-gray-300 rounded" value="1" min="1" required>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Prix unitaire *</label>
                <input type="number" name="items[${itemCount}][unit_price]" class="w-full px-3 py-2 border border-gray-300 rounded" value="${price}" step="0.01" min="0" required>
            </div>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="mt-2 text-red-600 hover:text-red-800 text-sm">Supprimer</button>
    `;
    container.appendChild(newItem);
    itemCount++;
    updateTotal();
}

function updateTotal() {
    let subtotal = 0;
    const items = document.querySelectorAll('.item-row');
    
    items.forEach(item => {
        const quantity = parseFloat(item.querySelector('input[name*="quantity"]')?.value || 0);
        const unitPrice = parseFloat(item.querySelector('input[name*="unit_price"]')?.value || 0);
        subtotal += quantity * unitPrice;
    });
    
    const tax = parseFloat(document.querySelector('input[name="tax"]').value || 0);
    const total = subtotal + tax;
    
    document.getElementById('total-display').textContent = total.toLocaleString('fr-FR') + ' FCFA';
}

// Écouter les changements
document.addEventListener('input', function(e) {
    if (e.target.name.includes('quantity') || e.target.name.includes('unit_price') || e.target.name === 'tax') {
        updateTotal();
    }
});

// Initialiser le total au chargement
document.addEventListener('DOMContentLoaded', updateTotal);
</script>
@endsection
