{{-- E3-04 – Carte cliquable des espaces convoyeur et voyageur.
     @include('partials.carte-action', ['route' => 'nom.de.la.route', 'titre' => '...', 'texte' => '...'])
     Tant que la route n'existe pas, la carte affiche « Bientôt disponible ». --}}
@php($disponible = Route::has($route))

<a href="{{ $disponible ? route($route) : '#' }}"
   class="block rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-thiesgo-green">
    <h2 class="text-lg font-semibold text-thiesgo-green">{{ $titre }}</h2>
    <p class="mt-2 text-sm text-gray-600">{{ $texte }}</p>
    @unless ($disponible)
        <span class="mt-3 inline-block text-xs font-medium text-thiesgo-orange">Bientôt disponible</span>
    @endunless
</a>
