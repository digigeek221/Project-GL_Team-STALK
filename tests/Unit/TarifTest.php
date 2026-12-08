<?php

namespace Tests\Unit;

use App\Support\Tarif;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * Règles de prix données par le client (issue #37).
 * Les tests fixent leurs propres valeurs : ils ne dépendent pas du tarif provisoire.
 */
class TarifTest extends TestCase
{
    public function test_il_y_a_au_moins_5_villes_de_destination(): void
    {
        $this->assertGreaterThanOrEqual(5, count(Tarif::villes()));
    }

    public function test_le_prix_d_une_place_depend_de_la_distance(): void
    {
        config(['covoiturage.prix_par_km' => 30, 'covoiturage.villes' => ['Dakar' => 70]]);

        $this->assertSame(70, Tarif::distance('Dakar'));
        $this->assertSame(2100, Tarif::prixPlace('Dakar'));
    }

    public function test_le_prix_est_arrondi_a_la_centaine(): void
    {
        config(['covoiturage.prix_par_km' => 30, 'covoiturage.villes' => ['Saint-Louis' => 195]]);

        $this->assertSame(5900, Tarif::prixPlace('Saint-Louis'));
    }

    public function test_un_paiement_est_partage_80_pour_le_convoyeur_et_20_pour_la_plateforme(): void
    {
        config(['covoiturage.commission_plateforme' => 0.20]);

        $this->assertSame(1600, Tarif::partConvoyeur(2000));
        $this->assertSame(400, Tarif::partPlateforme(2000));
    }

    public function test_les_deux_parts_redonnent_toujours_le_montant(): void
    {
        config(['covoiturage.commission_plateforme' => 0.20]);

        $this->assertSame(2150, Tarif::partConvoyeur(2150) + Tarif::partPlateforme(2150));
    }

    public function test_la_penalite_du_voyageur_vaut_20_pourcent_du_prix(): void
    {
        config(['covoiturage.taux_penalite_annulation_voyageur' => 0.20]);

        $this->assertSame(400, Tarif::penaliteAnnulationVoyageur(2000));
    }

    public function test_une_ville_inconnue_est_refusee(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Tarif::distance('Paris');
    }
}
