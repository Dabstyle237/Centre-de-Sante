<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Centre de Santé')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold">Centre de Santé</a>
            <div class="flex gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Accueil</a>
                    <a href="{{ route('patients.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Patients</a>
                    
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('doctors.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Médecins</a>
                        <a href="{{ route('medications.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Médicaments</a>
                        <a href="{{ route('invoices.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Factures</a>
                        <a href="{{ route('prescriptions.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Ordonnances</a>
                        <a href="{{ route('payments.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Paiements</a>
                        <a href="{{ route('exams.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Examens</a>
                    @endif
                    
                    <a href="{{ route('appointments.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Rendez-vous</a>
                    <a href="{{ route('consultations.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Consultations</a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:bg-blue-700 px-3 py-2 rounded">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Connexion</a>
                    <a href="{{ route('register') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Inscription</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <p>&copy; 2025 Centre de Santé. Tous droits réservés.</p>
    </footer>
</body>
</html>
