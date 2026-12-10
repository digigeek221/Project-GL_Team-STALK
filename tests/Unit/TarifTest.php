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

    /** Applique la formule PLAT-00 du cahier des charges final. */
    private function formulePlat00(): void
    {
        config([
            'covoiturage.prix_par_km' => 50,
            'covoiturage.supplement_peage' => 500,
            'covoiturage.supplement_climatisation' => 1000,
            'covoiturage.villes' => ['Dakar' => 70],
        ]);
    }

    public function test_le_prix_d_une_place_vaut_50_francs_par_km(): void
    {
        $this->formulePlat00();

        $this->assertSame(70, Tarif::distance('Dakar'));
        $this->assertSame(3500, Tarif::prixPlace('Dakar', peage: false, climatisee: false));
    }

    public function test_le_peage_ajoute_500_francs(): void
    {
        $this->formulePlat00();

        $this->assertSame(4000, Tarif::prixPlace('Dakar', peage: true, climatisee: false));
    }

    public function test_la_climatisation_ajoute_1000_francs(): void
    {
        $this->formulePlat00();

        $this->assertSame(4500, Tarif::prixPlace('Dakar', peage: false, climatisee: true));
        $this->assertSame(5000, Tarif::prixPlace('Dakar', peage: true, climatisee: true));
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
