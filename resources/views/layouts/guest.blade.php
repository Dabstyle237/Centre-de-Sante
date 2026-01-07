<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Centre de Santé')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-600 to-blue-800">
        <div class="w-full sm:max-w-md px-6 py-4 bg-white rounded-lg shadow-xl">
            <div class="flex justify-center mb-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-xl">C</div>
                    <span class="text-xl font-bold text-gray-800">Centre de Santé</span>
                </a>
            </div>
            @yield('content')
        </div>
    </div>
</body>
</html>
