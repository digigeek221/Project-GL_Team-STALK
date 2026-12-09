{{-- E3-04 – Espace du voyageur (issue #17) --}}
@extends('layouts.app')

@section('titre', 'Mon espace voyageur – ThièsGo')

@section('contenu')
    @php($solde = (float) (auth()->user()->wallet?->solde ?? 0))

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl text-thiesgo-green">Bonjour {{ auth()->user()->prenom }}</h1>
            <p class="mt-2 text-gray-600">Où allez-vous aujourd'hui ?</p>
        </div>

        <div class="rounded-2xl bg-thiesgo-lightgreen px-6 py-4">
            <p class="text-sm text-thiesgo-green">Solde de ma wallet</p>
            <p class="text-2xl font-semibold text-thiesgo-green">{{ number_format($solde, 0, ',', ' ') }} F</p>
        </div>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-3">
        @include('partials.carte-action', [
            'route' => 'voyageur.recherche',
            'titre' => 'Rechercher un voyage',
            'texte' => 'Trouvez un convoyeur qui part de Thiès vers votre destination.',
        ])
        @include('partials.carte-action', [
            'route' => 'voyageur.reservations.index',
            'titre' => 'Mes réservations',
            'texte' => "Suivez l'état de vos réservations : envoyée, confirmée, rejetée ou annulée.",
        ])
        @include('partials.carte-action', [
            'route' => 'voyageur.wallet',
            'titre' => 'Ma wallet',
            'texte' => 'Rechargez votre wallet pour payer vos voyages.',
        ])
    </div>
@endsection
