@extends('layouts.guest')

@section('title', 'Connexion - Centre de Santé')

@section('content')
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Centre de Santé</h1>
    <p class="text-center text-gray-600 mb-8">Connectez-vous à votre compte</p>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <p class="font-semibold">Les identifiants sont invalides</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                placeholder="votre@email.com"
                required 
                autofocus 
            />
            @error('email')
                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-gray-700 font-semibold mb-2">Mot de passe</label>
            <input 
                id="password" 
                type="password" 
                name="password" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                placeholder="••••••••"
                required 
            />
            @error('password')
                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" 
                    name="remember"
                />
                <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
            </label>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition mb-4"
        >
            Se connecter
        </button>

        <!-- Links -->
        <div class="text-center">
            @if (Route::has('password.request'))
                <a 
                    href="{{ route('password.request') }}" 
                    class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                >
                    Mot de passe oublié ?
                </a>
            @endif

            @if (Route::has('register'))
                <p class="text-gray-600 mt-4">
                    Pas encore inscrit ? 
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        S'inscrire
                    </a>
                </p>
            @endif
        </div>
    </form>

    <!-- Credentials Info -->
    <div class="mt-8 pt-6 border-t border-gray-200">
        <p class="text-gray-600 text-sm mb-3"><strong>Identifiants de test :</strong></p>
        <div class="bg-gray-50 p-3 rounded text-sm space-y-2">
            <div>
                <p class="text-gray-700"><strong>Email :</strong></p>
                <p class="text-blue-600 font-mono">test@example.com</p>
            </div>
            <div>
                <p class="text-gray-700"><strong>Mot de passe :</strong></p>
                <p class="text-blue-600 font-mono">password</p>
            </div>
        </div>
    </div>
@endsection
