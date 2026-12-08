{{-- E3-04 – Espace du convoyeur (issue #17) --}}
@extends('layouts.app')

@section('titre', 'Mon espace convoyeur – ThièsGo')

@section('contenu')
    <h1 class="font-display text-3xl text-thiesgo-green">Bonjour {{ auth()->user()->prenom }}</h1>
    <p class="mt-2 text-gray-600">Que voulez-vous faire aujourd'hui ?</p>

    <div class="mt-8 grid gap-4 md:grid-cols-3">
        @include('partials.carte-action', [
            'route' => 'convoyeur.voyages.create',
            'titre' => 'Planifier un voyage',
            'texte' => 'Proposez un trajet au départ de Thiès : destination, date, heure, péage ou route nationale.',
        ])
        @include('partials.carte-action', [
            'route' => 'convoyeur.voyages.index',
            'titre' => 'Mes voyages',
            'texte' => 'Démarrez, terminez ou annulez vos voyages.',
        ])
        @include('partials.carte-action', [
            'route' => 'convoyeur.reservations.index',
            'titre' => 'Réservations reçues',
            'texte' => 'Acceptez ou refusez les demandes des voyageurs.',
        ])
    </div>
@endsection
