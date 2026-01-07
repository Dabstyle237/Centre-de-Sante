<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENTRE DE SANTE - Accueil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold">C</div>
                <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-800">Centre de Santé</a>
            </div>
            <div class="flex gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Tableau de bord</a>
                @else
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">Connexion</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Inscription</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4">Bienvenue au Centre de Santé</h1>
            <p class="text-xl mb-8 text-blue-100">Gestion intégrée des patients, médecins et rendez-vous</p>
            @guest
                <a href="{{ route('login') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition inline-block">
                    Se connecter
                </a>
            @endguest
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Nos Services</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-white rounded-lg shadow-lg p-8 text-center hover:shadow-xl transition">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-gray-800">Gestion des Patients</h3>
                    <p class="text-gray-600">Enregistrement, suivi et gestion complète des dossiers patients</p>
                </div>

                <!-- Service 2 -->
                <div class="bg-white rounded-lg shadow-lg p-8 text-center hover:shadow-xl transition">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-gray-800">Rendez-vous</h3>
                    <p class="text-gray-600">Planification et gestion des rendez-vous avec les médecins</p>
                </div>

                <!-- Service 3 -->
                <div class="bg-white rounded-lg shadow-lg p-8 text-center hover:shadow-xl transition">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-gray-800">Facturation</h3>
                    <p class="text-gray-600">Gestion des factures et suivi des paiements</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-blue-50 py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Statistiques</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">{{ \App\Models\Patient::count() }}</div>
                    <p class="text-gray-600 font-semibold">Patients</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-green-600 mb-2">{{ \App\Models\Doctor::count() }}</div>
                    <p class="text-gray-600 font-semibold">Médecins</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-purple-600 mb-2">{{ \App\Models\Appointment::count() }}</div>
                    <p class="text-gray-600 font-semibold">Rendez-vous</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-orange-600 mb-2">{{ \App\Models\Invoice::count() }}</div>
                    <p class="text-gray-600 font-semibold">Factures</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4 text-gray-800">Prêt à commencer ?</h2>
            <p class="text-gray-600 mb-8 text-lg">Accédez à votre espace personnel en vous connectant</p>
            @guest
                <a href="{{ route('login') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition inline-block">
                    Se connecter maintenant
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition inline-block">
                    Aller au tableau de bord
                </a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 Centre de Santé. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
