{{-- E3-02 – Page de connexion. Page autonome provisoire : elle passera à @extends('layouts.app')
     quand le gabarit commun d'Abdoulaye (E3-03, issue #16) sera fusionné. --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion – Covoiturage Thiès</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-50 p-4 text-gray-900">
    <main class="w-full max-w-sm rounded-lg bg-white p-6 shadow">
        <h1 class="text-2xl font-semibold">Connexion</h1>
        <p class="mb-6 text-sm text-gray-600">Covoiturage au départ de Thiès</p>

        <form method="POST" action="{{ route('connexion') }}" class="space-y-4">
            @csrf

            <div>
                <label for="login" class="mb-1 block text-sm font-medium">E-mail ou numéro de téléphone</label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                       autocomplete="username" placeholder="exemple@mail.sn ou 77 123 45 67"
                       class="w-full rounded border border-gray-300 px-3 py-2">
                @error('login')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full rounded border border-gray-300 px-3 py-2">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="se_souvenir" value="1"> Se souvenir de moi
            </label>

            <button type="submit" class="w-full rounded bg-emerald-700 px-4 py-2 font-medium text-white hover:bg-emerald-800">
                Se connecter
            </button>
        </form>

        {{-- Les liens s'activeront tout seuls quand les inscriptions (S0-01, S0-02) existeront. --}}
        <p class="mt-6 text-sm text-gray-600">
            Pas encore de compte ? S'inscrire comme
            <a href="{{ Route::has('inscription.convoyeur') ? route('inscription.convoyeur') : '#' }}" class="underline">convoyeur</a>
            ou comme
            <a href="{{ Route::has('inscription.voyageur') ? route('inscription.voyageur') : '#' }}" class="underline">voyageur</a>.
        </p>
    </main>
</body>
</html>
