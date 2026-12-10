<?php

/*
|--------------------------------------------------------------------------
| Règles de la plateforme
|--------------------------------------------------------------------------
|
| D'après le cahier des charges final (9 décembre 2026, codes PLAT-xx) et les
| réponses du client du 7 décembre (questions Qxx), résumés dans
| docs/cahier-des-charges/README.md.
| Montants en francs CFA. Pour les calculs, utiliser App\Support\Tarif.
|
*/

return [

    // PLAT-00 : la plateforme calcule le prix d'un voyage : 50 F par km depuis Thiès,
    // + 500 F si le voyage passe par le péage, + 1 000 F si la voiture est climatisée.
    'prix_par_km' => 50,
    'supplement_peage' => 500,
    'supplement_climatisation' => 1000,

    // PLAT-01 et Q26 : la plateforme garde 20 % de chaque paiement, le convoyeur reçoit 80 %.
    'commission_plateforme' => 0.20,

    // Q21 et Q22 : pénalité fixe, débitée de la wallet du convoyeur qui annule un voyage.
    // Les voyageurs dont la réservation était confirmée sont remboursés sans compensation.
    'penalite_annulation_convoyeur' => 500,

    // PLAT-03 et Q30 : un voyageur qui annule une réservation confirmée paie 20 % du prix du voyage,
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
