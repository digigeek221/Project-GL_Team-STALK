<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Calculs de prix communs à toute l'équipe, d'après le cahier des charges final (PLAT-00 à PLAT-03)
 * et les réponses du client (issues #37 et #39).
 * Les valeurs sont dans config/covoiturage.php : on ne les recopie jamais dans le code.
 */
class Tarif
{
    /**
     * Villes de destination proposées, avec leur distance depuis Thiès en km (Q16, Q35).
     *
     * @return array<string, int>
     */
    public static function villes(): array
    {
        return config('covoiturage.villes');
    }

    /**
     * Distance entre Thiès et une ville de destination, en km.
     */
    public static function distance(string $ville): int
    {
        $villes = self::villes();

        if (! array_key_exists($ville, $villes)) {
            throw new InvalidArgumentException("Ville de destination inconnue : {$ville}");
        }

        return $villes[$ville];
    }

    /**
     * Prix d'une place, calculé par la plateforme (PLAT-00) :
     * 50 F par km, + 500 F si le voyage passe par le péage, + 1 000 F si la voiture est climatisée.
     */
    public static function prixPlace(string $ville, bool $peage, bool $climatisee): int
    {
        return self::distance($ville) * config('covoiturage.prix_par_km')
            + ($peage ? config('covoiturage.supplement_peage') : 0)
            + ($climatisee ? config('covoiturage.supplement_climatisation') : 0);
    }

    /**
     * Part de la plateforme sur un montant : 20 % (Q26).
     */
    public static function partPlateforme(float $montant): int
    {
        return (int) round($montant * config('covoiturage.commission_plateforme'));
    }

    /**
     * Part du convoyeur sur un montant : le reste, soit 80 % (Q26).
     * Les deux parts additionnées redonnent toujours le montant.
     */
    public static function partConvoyeur(float $montant): int
    {
        return (int) round($montant) - self::partPlateforme($montant);
    }

    /**
     * Pénalité quand un voyageur annule une réservation confirmée : 20 % du prix (Q30).
     */
    public static function penaliteAnnulationVoyageur(float $montant): int
    {
        return (int) round($montant * config('covoiturage.taux_penalite_annulation_voyageur'));
    }
}
