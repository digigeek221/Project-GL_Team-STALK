{{-- E3-04 – Page d'accueil publique (issue #17) --}}
@extends('layouts.app')

@section('titre', 'ThièsGo – Covoiturage au départ de Thiès')

@section('contenu')
    <section class="rounded-2xl bg-white p-8 shadow-sm md:p-12">
        <h1 class="font-display text-3xl text-thiesgo-green md:text-4xl">Voyagez depuis Thiès, ensemble</h1>
        <p class="mt-4 max-w-2xl text-lg text-gray-600">
            ThièsGo met en relation des conducteurs qui partent de Thiès et des voyageurs qui vont dans la même direction,
            partout au Sénégal. Chacun partage les frais du trajet.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            @auth
                <a href="{{ \App\Http\Controllers\Auth\ConnexionController::espaceDe(auth()->user()) }}"
                   class="rounded-xl bg-thiesgo-green px-6 py-3 font-semibold text-white hover:opacity-90">
                    Aller à mon espace
                </a>
            @else
                {{-- Les liens d'inscription s'activeront tout seuls avec CONV-00 et VOY-00 (#20, #21). --}}
                <a href="{{ Route::has('inscription.convoyeur') ? route('inscription.convoyeur') : '#' }}"
                   class="rounded-xl bg-thiesgo-green px-6 py-3 font-semibold text-white hover:opacity-90">
                    Je suis convoyeur : m'inscrire
                </a>
                <a href="{{ Route::has('inscription.voyageur') ? route('inscription.voyageur') : '#' }}"
                   class="rounded-xl bg-thiesgo-orange px-6 py-3 font-semibold text-white hover:opacity-90">
                    Je suis voyageur : m'inscrire
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-xl border border-thiesgo-green px-6 py-3 font-semibold text-thiesgo-green hover:bg-thiesgo-lightgreen">
                    Se connecter
                </a>
            @endauth
        </div>
    </section>

    {{-- Les avantages du covoiturage, repris du cahier des charges (§2) --}}
    <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Économies', 'Chacun réduit ses dépenses de transport, pour aller au travail comme pour changer de région.'],
            ["Plus d'options", 'Pratique pour rejoindre les zones moins bien desservies par les transports en commun ou les taxis.'],
            ['Moins de trafic', 'Moins de voitures qui roulent à vide, donc moins de pollution.'],
            ['Convivialité', "L'occasion de discuter et de rendre le trajet plus agréable."],
        ] as [$titre, $texte])
            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold text-thiesgo-green">{{ $titre }}</h2>
                <p class="mt-2 text-sm text-gray-600">{{ $texte }}</p>
            </div>
        @endforeach
    </section>
@endsection
