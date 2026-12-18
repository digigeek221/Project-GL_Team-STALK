@extends('layouts.app')

@section('titre', 'Inscription convoyeur – ThièsGo')

@section('contenu')
    <section class="mx-auto w-full max-w-2xl rounded-2xl bg-white p-6 shadow-sm md:p-8">
        <h1 class="font-display text-3xl text-thiesgo-green">Créer un compte convoyeur</h1>
        <p class="mt-2 text-gray-600">Renseignez vos informations et celles de votre voiture.</p>

       @if ($errors->any())
    <div class="mt-6 rounded-xl border border-red-300 bg-red-50 p-4 text-red-800" role="alert">
        <p class="font-semibold">Le formulaire contient des erreurs :</p>

        <ul class="mt-2 list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <form method="POST" action="{{ route('inscription.convoyeur.store') }}" class="mt-6 space-y-5">
            @csrf

            <fieldset class="grid gap-4 sm:grid-cols-2">
                <legend class="mb-3 font-semibold text-gray-900">Vos informations</legend>

                <div>
                    <label for="prenom" class="mb-1 block text-sm font-medium">Prénom</label>
                    <input id="prenom" name="prenom" value="{{ old('prenom') }}" required autocomplete="given-name"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('prenom') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nom" class="mb-1 block text-sm font-medium">Nom</label>
                    <input id="nom" name="nom" value="{{ old('nom') }}" required autocomplete="family-name"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('nom') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="date_naissance" class="mb-1 block text-sm font-medium">Date de naissance</label>
                    <input id="date_naissance" name="date_naissance" type="date" value="{{ old('date_naissance') }}"
                           max="{{ now()->subDay()->toDateString() }}" required autocomplete="bday"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('date_naissance') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="telephone" class="mb-1 block text-sm font-medium">Téléphone</label>
                    <input id="telephone" name="telephone" type="tel" value="{{ old('telephone') }}" required
                           autocomplete="tel" placeholder="77 123 45 67"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('telephone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="mb-1 block text-sm font-medium">Adresse e-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="adresse_domicile" class="mb-1 block text-sm font-medium">Adresse de domicile</label>
                    <input id="adresse_domicile" name="adresse_domicile" value="{{ old('adresse_domicile') }}" required
                           autocomplete="street-address" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('adresse_domicile') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            <fieldset class="grid gap-4 sm:grid-cols-2">
                <legend class="mb-3 font-semibold text-gray-900">Votre voiture</legend>

                <div>
                    <label for="marque" class="mb-1 block text-sm font-medium">Marque</label>
                    <input id="marque" name="marque" value="{{ old('marque') }}" required
                           class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('marque') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nombre_places" class="mb-1 block text-sm font-medium">Places disponibles</label>
                    <input id="nombre_places" name="nombre_places" type="number" min="1" max="255"
                           value="{{ old('nombre_places') }}" required
                           class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('nombre_places') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="climatisee" class="mb-1 block text-sm font-medium">Votre voiture est-elle climatisée ?</label>
                    <select id="climatisee" name="climatisee" required class="w-full rounded-xl border border-gray-300 px-3 py-2">
                        <option value="">Choisissez une réponse</option>
                        <option value="1" @selected(old('climatisee') === '1')>Oui</option>
                        <option value="0" @selected(old('climatisee') === '0')>Non</option>
                    </select>
                    @error('climatisee') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            <fieldset class="grid gap-4 sm:grid-cols-2">
                <legend class="mb-3 font-semibold text-gray-900">Sécurité du compte</legend>

                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                    <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirmer le mot de passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                           autocomplete="new-password" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                </div>
            </fieldset>

            <button type="submit" class="w-full rounded-xl bg-thiesgo-green px-5 py-3 font-semibold text-white hover:opacity-90">
                Créer mon compte convoyeur
            </button>
        </form>
    </section>
@endsection
