@extends('layouts.app')

@section('title', 'Modifier le Médicament')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Modifier {{ $medication->name }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form action="{{ route('medications.update', $medication) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="name">Nom *</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('name') border-red-500 @enderror" id="name" type="text" name="name" value="{{ old('name', $medication->name) }}" required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="description">Description</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded @error('description') border-red-500 @enderror" id="description" name="description">{{ old('description', $medication->description) }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="quantity">Quantité *</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('quantity') border-red-500 @enderror" id="quantity" type="number" name="quantity" value="{{ old('quantity', $medication->quantity) }}" required>
            @error('quantity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="price">Prix *</label>
            <input class="w-full px-4 py-2 border border-gray-300 rounded @error('price') border-red-500 @enderror" id="price" type="number" step="0.01" name="price" value="{{ old('price', $medication->price) }}" required>
            @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="expiration_date">Date d'expiration</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('expiration_date') border-red-500 @enderror" id="expiration_date" type="date" name="expiration_date" value="{{ old('expiration_date', $medication->expiration_date) }}">
                @error('expiration_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="min_stock">Stock minimum</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('min_stock') border-red-500 @enderror" id="min_stock" type="number" name="min_stock" value="{{ old('min_stock', $medication->min_stock) }}">
                @error('min_stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="supplier">Fournisseur</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('supplier') border-red-500 @enderror" id="supplier" type="text" name="supplier" value="{{ old('supplier', $medication->supplier) }}">
                @error('supplier') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="category">Catégorie</label>
                <input class="w-full px-4 py-2 border border-gray-300 rounded @error('category') border-red-500 @enderror" id="category" type="text" name="category" value="{{ old('category', $medication->category) }}" placeholder="Antibiotique, antalgique...">
                @error('category') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Valeurs par défaut pour les ordonnances -->
        <div class="mb-6 bg-blue-50 p-4 rounded">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Valeurs par défaut pour les ordonnances</h3>
            <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="default_dosage">Dosage par défaut</label>
                    <input class="w-full px-4 py-2 border border-gray-300 rounded @error('default_dosage') border-red-500 @enderror" id="default_dosage" type="text" name="default_dosage" value="{{ old('default_dosage', $medication->default_dosage) }}" placeholder="1 comprimé matin et soir">
                    @error('default_dosage') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    <p class="text-sm text-gray-600 mt-1">Ce dosage sera automatiquement proposé lors de la prescription</p>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="default_duration">Durée par défaut</label>
                    <input class="w-full px-4 py-2 border border-gray-300 rounded @error('default_duration') border-red-500 @enderror" id="default_duration" type="text" name="default_duration" value="{{ old('default_duration', $medication->default_duration) }}" placeholder="7 jours">
                    @error('default_duration') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    <p class="text-sm text-gray-600 mt-1">Cette durée sera automatiquement proposée lors de la prescription</p>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="default_instructions">Instructions par défaut</label>
                    <textarea class="w-full px-4 py-2 border border-gray-300 rounded @error('default_instructions') border-red-500 @enderror" id="default_instructions" name="default_instructions" rows="2" placeholder="À prendre après les repas">{{ old('default_instructions', $medication->default_instructions) }}</textarea>
                    @error('default_instructions') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    <p class="text-sm text-gray-600 mt-1">Ces instructions seront automatiquement proposées lors de la prescription</p>
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700" type="submit">Mettre à jour</button>
            <a href="{{ route('medications.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Annuler</a>
        </div>
    </form>
</div>
@endsection

