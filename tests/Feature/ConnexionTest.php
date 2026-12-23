<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ConnexionTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_page_de_connexion_s_affiche(): void
    {
        $this->get('/connexion')
            ->assertOk()
            ->assertSee('Se connecter');
    }

    public function test_bons_identifiants_connectent_l_utilisateur(): void
    {
        $user = User::factory()->create(['role' => 'voyageur']);

        $this->post('/connexion', [
            'role' => $user->role,
            'login' => $user->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_on_peut_se_connecter_avec_son_numero_de_telephone(): void
    {
        $this->exigerLaColonne('telephone');

        $user = User::factory()->create([
            'role' => 'voyageur',
            'telephone' => '771234567',
        ]);

        $this->post('/connexion', [
            'role' => $user->role,
            'login' => '77 123 45 67',
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_le_telephone_marche_aussi_avec_l_indicatif(): void
    {
        $this->exigerLaColonne('telephone');

        $user = User::factory()->create([
            'role' => 'voyageur',
            'telephone' => '771234567',
        ]);

        $this->post('/connexion', [
            'role' => $user->role,
            'login' => '+221 77 123 45 67',
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_un_convoyeur_qui_se_connecte_arrive_dans_son_espace(): void
    {
        $this->exigerLaColonne('role');

        $convoyeur = User::factory()->create(['role' => 'convoyeur']);

        $this->post('/connexion', [
            'role' => 'convoyeur',
            'login' => $convoyeur->email,
            'password' => 'password',
        ])->assertRedirect('/convoyeur');
    }

    public function test_un_voyageur_qui_se_connecte_arrive_dans_son_espace(): void
    {
        $this->exigerLaColonne('role');

        $voyageur = User::factory()->create(['role' => 'voyageur']);

        $this->post('/connexion', [
            'role' => 'voyageur',
            'login' => $voyageur->email,
            'password' => 'password',
        ])->assertRedirect('/voyageur');
    }

    public function test_un_mauvais_mot_de_passe_affiche_une_erreur(): void
    {
        $user = User::factory()->create(['role' => 'voyageur']);

        $this->from('/connexion')
            ->post('/connexion', [
                'role' => $user->role,
                'login' => $user->email,
                'password' => 'mauvais-mot-de-passe',
            ])
            ->assertRedirect('/connexion')
            ->assertSessionHasErrors(['login' => 'Identifiants incorrects.']);

        $this->assertGuest();
    }

    public function test_apres_la_deconnexion_les_espaces_ne_sont_plus_accessibles(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/deconnexion')
            ->assertRedirect('/');

        $this->assertGuest();

        $this->get('/voyageur')->assertRedirect('/connexion');
    }

    public function test_un_visiteur_non_connecte_est_renvoye_vers_la_connexion(): void
    {
        $this->get('/voyageur')->assertRedirect('/connexion');
        $this->get('/convoyeur')->assertRedirect('/connexion');
    }

    public function test_un_voyageur_ne_peut_pas_ouvrir_l_espace_convoyeur(): void
    {
        $voyageur = User::factory()->make(['role' => 'voyageur']);

        $this->actingAs($voyageur)->get('/convoyeur')->assertForbidden();
    }

    public function test_un_convoyeur_ne_peut_pas_ouvrir_l_espace_voyageur(): void
    {
        $convoyeur = User::factory()->make(['role' => 'convoyeur']);

        $this->actingAs($convoyeur)->get('/voyageur')->assertForbidden();
    }

    public function test_chacun_peut_ouvrir_son_propre_espace(): void
    {
        $this->actingAs(User::factory()->make(['role' => 'convoyeur']))
            ->get('/convoyeur')->assertOk();

        $this->actingAs(User::factory()->make(['role' => 'voyageur']))
            ->get('/voyageur')->assertOk();
    }

    public function test_un_utilisateur_deja_connecte_qui_ouvre_la_connexion_va_dans_son_espace(): void
    {
        $convoyeur = User::factory()->make(['role' => 'convoyeur']);

        $this->actingAs($convoyeur)
            ->get('/connexion')
            ->assertRedirect('/convoyeur');
    }

    private function exigerLaColonne(string $colonne): void
    {
        if (! Schema::hasColumn('users', $colonne)) {
            $this->markTestSkipped("En attente de la colonne « {$colonne} » (E3-01, issue #14).");
        }
    }
}
