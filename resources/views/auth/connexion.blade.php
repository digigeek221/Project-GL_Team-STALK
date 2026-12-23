{{-- E3-02 – Page de connexion (issue #15), dans le cadre commun (E3-03). --}}
@extends('layouts.app')

@section('titre', 'Connexion – ThièsGo')

@section('contenu')
    <div>
        <h1>Connexion</h1>
        <p>Covoiturage au départ de Thiès</p>

        <form method="POST" action="{{ route('connexion') }}">
            @csrf

            <div>
                <label for="role">Type de compte</label>
                <select id="role" name="role" required>
                    <option value="">Choisissez votre type de compte</option>
                    <option value="convoyeur" @selected(old('role') === 'convoyeur')>Convoyeur</option>
                    <option value="voyageur" @selected(old('role') === 'voyageur')>Voyageur</option>
                </select>
                @error('role')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="login">E-mail ou numéro de téléphone</label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                       autocomplete="username" placeholder="exemple@mail.sn ou 77 123 45 67">
                @error('login')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
                @error('password')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <p>
            Pas encore de compte ? S'inscrire comme
            <a href="{{ Route::has('inscription.convoyeur') ? route('inscription.convoyeur') : '#' }}">convoyeur</a>
            ou comme
            <a href="{{ Route::has('inscription.voyageur') ? route('inscription.voyageur') : '#' }}">voyageur</a>.
        </p>
    </div>
@endsection
