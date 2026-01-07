@extends('layouts.app')

@section('title', 'Détails du Médicament')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">{{ $medication->name }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <div class="mb-4">
        <span class="font-bold text-gray-700">Description:</span>
        <p class="text-gray-600">{{ $medication->description ?? '-' }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Quantité:</span>
        <p class="text-gray-600">{{ $medication->quantity }}</p>
    </div>

    <div class="mb-4">
        <span class="font-bold text-gray-700">Prix:</span>
        <p class="text-gray-600">{{ number_format($medication->price, 0, ',', ' ') }} FCFA</p>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <span class="font-bold text-gray-700">Date d'expiration:</span>
            <p class="text-gray-600">{{ $medication->expiration_date ?? '-' }}</p>
        </div>
        <div>
            <span class="font-bold text-gray-700">Stock minimum:</span>
            <p class="text-gray-600">{{ $medication->min_stock }}</p>
        </div>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <span class="font-bold text-gray-700">Fournisseur:</span>
            <p class="text-gray-600">{{ $medication->supplier ?? '-' }}</p>
        </div>
        <div>
            <span class="font-bold text-gray-700">Catégorie:</span>
            <p class="text-gray-600">{{ $medication->category ?? '-' }}</p>
        </div>
    </div>

    <div class="flex gap-2 mt-6">
        <a href="{{ route('medications.edit', $medication) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
        <a href="{{ route('medications.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Retour</a>
    </div>
</div>
@endsection
