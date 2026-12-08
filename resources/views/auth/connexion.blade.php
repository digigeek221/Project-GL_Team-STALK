{{-- E3-02 – Page de connexion (issue #15), dans le cadre commun (E3-03). --}}
@extends('layouts.app')

@section('titre', 'Connexion – ThièsGo')

@section('contenu')
    <div class="mx-auto w-full max-w-sm rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="font-display text-2xl text-thiesgo-green">Connexion</h1>
        <p class="mb-6 text-sm text-gray-600">Covoiturage au départ de Thiès</p>

        <form method="POST" action="{{ route('connexion') }}" class="space-y-4">
            @csrf

            <div>
                <label for="login" class="mb-1 block text-sm font-medium">E-mail ou numéro de téléphone</label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                       autocomplete="username" placeholder="exemple@mail.sn ou 77 123 45 67"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2">
                @error('login')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-xl bg-thiesgo-green px-4 py-2 font-semibold text-white hover:opacity-90">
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
    </div>
@endsection
