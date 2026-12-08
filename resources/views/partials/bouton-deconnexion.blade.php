{{-- E3-02 – Bouton « Se déconnecter ». À placer dans le menu avec : @include('partials.bouton-deconnexion') --}}
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="rounded border border-gray-300 px-3 py-1 text-sm hover:bg-gray-100">
        Se déconnecter
    </button>
</form>
