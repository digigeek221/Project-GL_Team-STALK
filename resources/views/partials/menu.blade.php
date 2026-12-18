<nav class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-medium text-gray-600">
    @guest
        <a href="/" class="hover:text-thiesgo-green">Accueil</a>
        <a href="{{ route('login') }}" class="hover:text-thiesgo-green">Se connecter</a>
        <a href="{{ route('inscription.convoyeur') }}" class="font-semibold text-thiesgo-orange">S'inscrire</a>
    @endguest

    @auth
        @if (auth()->user()->role === 'convoyeur')
            <a href="#" class="hover:text-thiesgo-green">Mon espace</a>
            <a href="#" class="hover:text-thiesgo-green">Planifier un voyage</a>
            <a href="#" class="hover:text-thiesgo-green">Mes voyages</a>
            <a href="#" class="hover:text-thiesgo-green">Réservations reçues</a>
        @elseif (auth()->user()->role === 'voyageur')
            <a href="#" class="hover:text-thiesgo-green">Mon espace</a>
            <a href="#" class="hover:text-thiesgo-green">Rechercher un voyage</a>
            <a href="#" class="hover:text-thiesgo-green">Mes réservations</a>
            <a href="#" class="hover:text-thiesgo-green">Ma wallet</a>
        @endif

        <!-- On utilise le composant de Mouhamed -->
        @include('partials.bouton-deconnexion')
    @endauth
</nav>
