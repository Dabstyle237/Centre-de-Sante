@extends('layouts.app')

@section('title', 'Modifier l\'Ordonnance')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Modifier l'ordonnance #{{ $prescription->id }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-4xl">
    <form action="{{ route('prescriptions.update', $prescription) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2" for="consultation_id">Consultation *</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded @error('consultation_id') border-red-500 @enderror" id="consultation_id" name="consultation_id" required>
                <option value="">Sélectionner une consultation</option>
                @foreach($consultations as $consultation)
                    <option value="{{ $consultation->id }}" {{ old('consultation_id', $prescription->consultation_id) == $consultation->id ? 'selected' : '' }}>
                        {{ optional($consultation->consulted_at)->format('d/m/Y H:i') ?? 'N/A' }} -
                        {{ optional($consultation->patient)->name }} / {{ optional($consultation->doctor)->name }}
                    </option>
                @endforeach
            </select>
            @error('consultation_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Médicaments Section -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Médicaments prescrits</h3>
                <button type="button" onclick="addMedication()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                    + Ajouter un médicament
                </button>
            </div>

            <div id="medications-container" class="space-y-4">
                @foreach($prescription->items as $index => $item)
                    <div class="medication-row border border-gray-200 rounded p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Médicament *</label>
                                <select name="medications[{{ $index }}][medication_id]" class="w-full px-3 py-2 border border-gray-300 rounded medication-select" required onchange="updateMedicationFields({{ $index }})">
                                    <option value="">Sélectionner un médicament</option>
                                    @foreach($medications as $medication)
                                        <option value="{{ $medication->id }}" 
                                                data-dosage="{{ $medication->default_dosage ?? '' }}"
                                                data-duration="{{ $medication->default_duration ?? '' }}"
                                                data-instructions="{{ $medication->default_instructions ?? '' }}"
                                                {{ old("medications.{$index}.medication_id", $item->medication_id) == $medication->id ? 'selected' : '' }}>
                                            {{ $medication->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Dosage *</label>
                                <input type="text" name="medications[{{ $index }}][dosage]" class="w-full px-3 py-2 border border-gray-300 rounded dosage-field" value="{{ old("medications.{$index}.dosage", $item->dosage) }}" placeholder="1 comprimé matin et soir" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Durée du traitement</label>
                                <input type="text" name="medications[{{ $index }}][duration]" class="w-full px-3 py-2 border border-gray-300 rounded duration-field" value="{{ old("medications.{$index}.duration", $item->duration) }}" placeholder="7 jours">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Instructions</label>
                                <input type="text" name="medications[{{ $index }}][instructions]" class="w-full px-3 py-2 border border-gray-300 rounded instructions-field" value="{{ old("medications.{$index}.instructions", $item->instructions) }}" placeholder="À prendre après les repas">
                            </div>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="mt-2 text-red-600 hover:text-red-800 text-sm">Supprimer ce médicament</button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Résumé -->
        <div class="mb-6 bg-blue-50 p-4 rounded">
            <div class="text-center">
                <span class="text-gray-700 font-semibold">Nombre de médicaments: </span>
                <span id="medication-count" class="text-blue-600 font-bold text-xl">{{ $prescription->items->count() }}</span>
            </div>
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Mettre à jour l'ordonnance</button>
            <a href="{{ route('prescriptions.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>

<script>
let medicationCount = {{ $prescription->items->count() }};

function addMedication() {
    const container = document.getElementById('medications-container');
    const newMedication = document.createElement('div');
    newMedication.className = 'medication-row border border-gray-200 rounded p-4';
    newMedication.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Médicament *</label>
                <select name="medications[${medicationCount}][medication_id]" class="w-full px-3 py-2 border border-gray-300 rounded medication-select" required onchange="updateMedicationFields(${medicationCount})">
                    <option value="">Sélectionner un médicament</option>
                    @foreach($medications as $medication)
                        <option value="{{ $medication->id }}" 
                                data-dosage="{{ $medication->default_dosage ?? '' }}"
                                data-duration="{{ $medication->default_duration ?? '' }}"
                                data-instructions="{{ $medication->default_instructions ?? '' }}">
                            {{ $medication->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Dosage *</label>
                <input type="text" name="medications[${medicationCount}][dosage]" class="w-full px-3 py-2 border border-gray-300 rounded dosage-field" placeholder="1 comprimé matin et soir" required>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Durée du traitement</label>
                <input type="text" name="medications[${medicationCount}][duration]" class="w-full px-3 py-2 border border-gray-300 rounded duration-field" placeholder="7 jours">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Instructions</label>
                <input type="text" name="medications[${medicationCount}][instructions]" class="w-full px-3 py-2 border border-gray-300 rounded instructions-field" placeholder="À prendre après les repas">
            </div>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="mt-2 text-red-600 hover:text-red-800 text-sm">Supprimer ce médicament</button>
    `;
    container.appendChild(newMedication);
    medicationCount++;
    updateCount();
}

function updateMedicationFields(index) {
    const select = document.querySelector(`select[name="medications[${index}][medication_id]"]`);
    const selectedOption = select.options[select.selectedIndex];
    
    const dosageField = document.querySelector(`input[name="medications[${index}][dosage]"]`);
    const durationField = document.querySelector(`input[name="medications[${index}][duration]"]`);
    const instructionsField = document.querySelector(`input[name="medications[${index}][instructions]"]`);
    
    if (selectedOption.value) {
        dosageField.value = selectedOption.dataset.dosage || '';
        durationField.value = selectedOption.dataset.duration || '';
        instructionsField.value = selectedOption.dataset.instructions || '';
    } else {
        dosageField.value = '';
        durationField.value = '';
        instructionsField.value = '';
    }
}

function updateCount() {
    const count = document.querySelectorAll('.medication-row').length;
    document.getElementById('medication-count').textContent = count;
}

// Écouter les suppressions
document.addEventListener('click', function(e) {
    if (e.target.textContent === 'Supprimer ce médicament') {
        setTimeout(updateCount, 100);
    }
});
</script>
@endsection


