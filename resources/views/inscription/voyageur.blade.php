@extends('layouts.app')

@section('titre', 'Inscription voyageur – ThièsGo')

@section('contenu')
    <div class="mx-auto w-full max-w-lg rounded-2xl bg-white p-6 shadow-sm">

        <h1 class="font-display text-2xl text-thiesgo-green">
            Inscription voyageur
        </h1>

        <p class="mb-6 text-sm text-gray-600">
            Créez votre compte pour voyager avec ThièsGo.
        </p>

        <form method="POST" action="{{ route('inscription.voyageur.store') }}" class="space-y-4">
            @csrf

            {{-- Prénom --}}
            <div>
                <label for="prenom" class="mb-1 block text-sm font-medium">
                    Prénom
                </label>

                <input
                    id="prenom"
                    name="prenom"
                    type="text"
                    value="{{ old('prenom') }}"
                    required
                    maxlength="80"
                    autocomplete="given-name"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2"
                >

                @error('prenom')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nom --}}
            <div>
                <label for="nom" class="mb-1 block text-sm font-medium">
                    Nom
                </label>

                <input
                    id="nom"
                    name="nom"
                    type="text"
                    value="{{ old('nom') }}"
                    required
                    maxlength="80"
                    autocomplete="family-name"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2"
                >

                @error('nom')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Date de naissance --}}
            <div>
                <label for="date_naissance" class="mb-1 block text-sm font-medium">
                    Date de naissance
                </label>

                <input
                    id="date_naissance"
                    name="date_naissance"
                    type="date"
                    value="{{ old('date_naissance') }}"
                    max="{{ date('Y-m-d', strtotime('-1 day')) }}"
                    required
                    autocomplete="bday"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2"
                >

                @error('date_naissance')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Téléphone --}}
            <div>
                <label for="telephone" class="mb-1 block text-sm font-medium">
                    Numéro de téléphone
                </label>

                <input
                    id="telephone"
                    name="telephone"
                    type="tel"
                    value="{{ old('telephone') }}"
                    required
                    placeholder="77 123 45 67"
                    autocomplete="tel"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2"
                >

                @error('telephone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Adresse --}}
            <div>
                <label for="adresse_domicile" class="mb-1 block text-sm font-medium">
                    Adresse de domicile
                </label>

                <input
                    id="adresse_domicile"
                    name="adresse_domicile"
                    type="text"
                    value="{{ old('adresse_domicile') }}"
                    required
                    maxlength="255"
                    autocomplete="street-address"
                    placeholder="Exemple : Thiès, quartier Mbour 3"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2"
                >

                @error('adresse_domicile')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- E-mail --}}
            <div>
                <label for="email" class="mb-1 block text-sm font-medium">
                    Adresse e-mail (votre identifiant)
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="exemple@mail.sn"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2"
                >

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mot de passe --}}
            <div>
                <label for="password" class="mb-1 block text-sm font-medium">
                    Mot de passe
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2"
                >

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmation --}}
            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium">
                    Confirmer le mot de passe
                </label>

                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2"
                >
            </div>

            {{-- Bouton --}}
            <button
                type="submit"
                class="w-full rounded-xl bg-thiesgo-green px-4 py-3 font-semibold text-white hover:opacity-90"
            >
                Créer mon compte
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Vous avez déjà un compte ?
            <a href="{{ route('login') }}" class="font-semibold underline">
                Se connecter
            </a>
        </p>

    </div>
@endsection