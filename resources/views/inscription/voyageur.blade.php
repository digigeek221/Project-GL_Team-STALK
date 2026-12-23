@extends('layouts.app')

@section('titre', 'Inscription voyageur - ThièsGo')

@section('contenu')
    <h1>Inscription voyageur</h1>

    <p>Créez votre compte pour voyager avec ThièsGo.</p>

    <form method="POST" action="{{ route('inscription.voyageur.store') }}">
        @csrf

        <div>
            <label for="prenom">Prénom</label>
            <input id="prenom" name="prenom" type="text"
                value="{{ old('prenom') }}" required maxlength="80"
                autocomplete="given-name">
            @error('prenom')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nom">Nom</label>
            <input id="nom" name="nom" type="text"
                value="{{ old('nom') }}" required maxlength="80"
                autocomplete="family-name">
            @error('nom')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="date_naissance">Date de naissance</label>
            <input id="date_naissance" name="date_naissance" type="date"
                value="{{ old('date_naissance') }}"
                max="{{ date('Y-m-d', strtotime('-1 day')) }}"
                required autocomplete="bday">
            @error('date_naissance')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="telephone">Numéro de téléphone</label>
            <input id="telephone" name="telephone" type="tel"
                value="{{ old('telephone') }}" required
                placeholder="77 123 45 67" autocomplete="tel">
            @error('telephone')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="adresse_domicile">Adresse de domicile</label>
            <input id="adresse_domicile" name="adresse_domicile" type="text"
                value="{{ old('adresse_domicile') }}" required maxlength="255"
                autocomplete="street-address"
                placeholder="Exemple : Thiès, quartier Mbour 3">
            @error('adresse_domicile')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Adresse e-mail (votre identifiant)</label>
            <input id="email" name="email" type="email"
                value="{{ old('email') }}" required
                autocomplete="email" placeholder="exemple@mail.sn">
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password"
                required minlength="8" autocomplete="new-password">
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation"
                type="password" required minlength="8"
                autocomplete="new-password">
        </div>

        <button type="submit">Créer mon compte</button>
    </form>

    <p>
        Vous avez déjà un compte ?
        <a href="{{ route('login') }}">Se connecter</a>
    </p>
@endsection