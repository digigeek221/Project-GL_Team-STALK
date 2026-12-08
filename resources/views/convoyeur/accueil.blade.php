{{-- Page provisoire (E3-02). Sérigne la remplira dans le cadre commun (E3-04, issue #17). --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Espace convoyeur – Covoiturage Thiès</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="p-6 text-gray-900">
    <h1 class="text-2xl font-semibold">Espace convoyeur</h1>
    <p class="mb-4">Bonjour {{ auth()->user()->prenom ?? auth()->user()->name }}</p>
    @include('partials.bouton-deconnexion')
</body>
</html>
