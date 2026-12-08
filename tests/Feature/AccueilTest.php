<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * E3-04 – Page d'accueil et espaces convoyeur et voyageur (issue #17).
 * Chaque test vérifie un point de la liste « À vérifier » de l'issue.
 */
class AccueilTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_accueil_affiche_les_trois_boutons(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Je suis convoyeur')
            ->assertSee('Je suis voyageur')
            ->assertSee('Se connecter');
    }

    public function test_un_utilisateur_connecte_voit_le_lien_vers_son_espace(): void
    {
        $convoyeur = User::factory()->create(['role' => 'convoyeur']);

        $this->actingAs($convoyeur)->get('/')
            ->assertSee('Aller à mon espace')
            ->assertDontSee('Je suis voyageur');
    }

    public function test_un_convoyeur_voit_son_espace_avec_son_prenom(): void
    {
        $convoyeur = User::factory()->create(['role' => 'convoyeur', 'prenom' => 'Moussa']);

        $this->actingAs($convoyeur)->get('/convoyeur')
            ->assertOk()
            ->assertSee('Bonjour Moussa')
            ->assertSee('Planifier un voyage')
            ->assertSee('Mes voyages')
            ->assertSee('Réservations reçues');
    }

    public function test_un_voyageur_voit_son_espace_avec_son_prenom_et_son_solde(): void
    {
        $voyageur = User::factory()->create(['role' => 'voyageur', 'prenom' => 'Aminata']);
        $voyageur->wallet->update(['solde' => 5000]);

        $this->actingAs($voyageur)->get('/voyageur')
            ->assertOk()
            ->assertSee('Bonjour Aminata')
            ->assertSee('5 000 F')
            ->assertSee('Rechercher un voyage')
            ->assertSee('Mes réservations')
            ->assertSee('Ma wallet');
    }

    public function test_les_pages_utilisent_le_cadre_commun(): void
    {
        $piedDePage = 'ThièsGo, covoiturage depuis Thiès';

        $this->get('/')->assertSee($piedDePage);
        $this->get('/connexion')->assertSee($piedDePage);
        $this->actingAs(User::factory()->create(['role' => 'convoyeur']))->get('/convoyeur')->assertSee($piedDePage);
        $this->actingAs(User::factory()->create(['role' => 'voyageur']))->get('/voyageur')->assertSee($piedDePage);
    }

    public function test_une_fonctionnalite_pas_encore_codee_est_signalee(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'voyageur']))->get('/voyageur')
            ->assertSee('Bientôt disponible');
    }
}
