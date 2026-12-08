<?php

/*
|--------------------------------------------------------------------------
| Règles de la plateforme que le cahier des charges ne fixe pas encore
|--------------------------------------------------------------------------
|
| Montants en francs CFA. Valeurs PROVISOIRES, choisies par le chef de projet
| en attendant la réponse du professeur.
| Utilisation : config('covoiturage.penalite_annulation_voyageur')
|
*/

return [

    // CONV-04 : pénalité quand un convoyeur annule un voyage planifié
    'penalite_annulation_convoyeur' => 1000,

    // VOY-04 : pénalité quand un voyageur annule une réservation confirmée
    'penalite_annulation_voyageur' => 1000,

];
