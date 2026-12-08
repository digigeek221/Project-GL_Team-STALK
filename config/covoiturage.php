<?php

/*
|--------------------------------------------------------------------------
| Règles de la plateforme
|--------------------------------------------------------------------------
|
| D'après les réponses du client (M. Fall) du 7 décembre 2026. Les numéros
| renvoient aux questions résumées dans docs/cahier-des-charges/README.md.
| Montants en francs CFA. Pour les calculs, utiliser App\Support\Tarif.
|
*/

return [

    // Q15 : la plateforme fixe le prix d'une place selon la distance depuis Thiès.
    // Tarif PROVISOIRE : le client ne l'a pas précisé, il est à fixer par le chef de projet.
    'prix_par_km' => 30,

    // Q26 : la plateforme garde 20 % de chaque paiement, le convoyeur reçoit 80 %.
    'commission_plateforme' => 0.20,

    // Q21 et Q22 : pénalité fixe, débitée de la wallet du convoyeur qui annule un voyage.
    // Les voyageurs dont la réservation était confirmée sont remboursés sans compensation.
    'penalite_annulation_convoyeur' => 500,

    // Q30 : un voyageur qui annule une réservation confirmée paie 20 % du prix du voyage,
    // partagés entre le convoyeur (80 %) et la plateforme (20 %).
    'taux_penalite_annulation_voyageur' => 0.20,

    // Q23 : à l'inscription, la plateforme peut offrir un montant de départ, au hasard entre ces deux valeurs.
    'credit_initial_min' => 500,
    'credit_initial_max' => 5000,

    // Q16 et Q35 : au moins 5 villes de destination, avec une table fixe des distances depuis Thiès (en km).
    // Distances APPROXIMATIVES par la route : à vérifier.
    'villes' => [
        'Dakar' => 70,
        'Mbour' => 60,
        'Touba' => 120,
        'Kaolack' => 140,
        'Saint-Louis' => 195,
        'Ziguinchor' => 450,
    ],

];
