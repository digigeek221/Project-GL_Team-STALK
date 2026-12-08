<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'ThièsGo - Covoiturage au départ de Thiès')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Protection de @vite demandée par Mouhamed (Point 2) --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="flex min-h-screen flex-col bg-thiesgo-bg font-sans text-gray-900 antialiased">

    {{-- 1. En-tête : logo + menu --}}
    <header class="sticky top-0 z-50 border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-3">
            <a href="/" class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-thiesgo-green text-sm font-bold text-white">T</span>
                <span class="font-display text-xl text-thiesgo-green">ThièsGo</span>
            </a>
            @include('partials.menu')
        </div>
    </header>

    {{-- 2. Zone des messages --}}
    <div class="mx-auto mt-6 w-full max-w-[1200px] px-4">
        @if (session('succes'))
            <div class="mb-4 rounded-xl border border-thiesgo-green bg-thiesgo-lightgreen px-4 py-3 font-medium text-thiesgo-green">
                {{ session('succes') }}
            </div>
        @endif

        @if (session('erreur'))
            <div class="mb-4 rounded-xl border border-thiesgo-orange bg-orange-50 px-4 py-3 font-medium text-thiesgo-orange">
                {{ session('erreur') }}
            </div>
        @endif
    </div>

    {{-- 3. Contenu de la page --}}
    <main class="mx-auto w-full max-w-[1200px] flex-1 px-4 py-8">
        @yield('contenu')
    </main>

    {{-- 4. Pied de page --}}
    <footer class="bg-thiesgo-green text-white">
        <div class="mx-auto flex max-w-[1200px] flex-col items-center justify-between gap-2 px-4 py-6 text-sm md:flex-row">
            <span class="font-semibold">ThièsGo, covoiturage depuis Thiès vers tout le Sénégal</span>
            <span class="text-gray-300">&copy; {{ date('Y') }} ThièsGo, Thiès, Sénégal</span>
        </div>
    </footer>

</body>
</html>