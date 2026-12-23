<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InscriptionVoyageurTest extends TestCase
{
    use RefreshDatabase;

    private function donneesInscription(array $modifications = []): array
    {
        return array_merge([
            'prenom' => 'Mamadou',
            'nom' => 'Diallo',
            'date_naissance' => '2000-05-15',
            'telephone' => '771234567',
            'adresse_domicile' => 'Thies, Senegal',
            'email' => 'mamadou@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ], $modifications);
    }

    public function test_la_page_inscription_voyageur_s_affiche(): void
    {
        $this->get('/inscription/voyageur')->assertOk();
    }

    public function test_un_voyageur_peut_utiliser_le_telephone_et_email_d_un_convoyeur(): void
    {
        User::factory()->create([
            'role' => 'convoyeur',
            'telephone' => '771234567',
            'email' => 'mamadou@example.com',
        ]);

        $this->post('/inscription/voyageur', $this->donneesInscription())
            ->assertRedirect(route('voyageur.accueil'));

        $this->assertDatabaseHas('users', [
            'role' => 'voyageur',
            'telephone' => '771234567',
            'email' => 'mamadou@example.com',
        ]);

        $this->assertAuthenticated();
    }

    public function test_un_voyageur_ne_peut_pas_reutiliser_email_d_un_autre_voyageur(): void
    {
        User::factory()->create([
            'role' => 'voyageur',
            'email' => 'mamadou@example.com',
        ]);

        $this->from('/inscription/voyageur')
            ->post('/inscription/voyageur', $this->donneesInscription([
                'telephone' => '781234567',
            ]))
            ->assertRedirect('/inscription/voyageur')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_un_voyageur_ne_peut_pas_reutiliser_le_numero_d_un_autre_voyageur(): void
    {
        User::factory()->create([
            'role' => 'voyageur',
            'telephone' => '771234567',
        ]);

        $this->from('/inscription/voyageur')
            ->post('/inscription/voyageur', $this->donneesInscription([
                'email' => 'autre@example.com',
            ]))
            ->assertRedirect('/inscription/voyageur')
            ->assertSessionHasErrors('telephone');

        $this->assertGuest();
    }

    public function test_un_portefeuille_est_cree_automatiquement_pour_le_voyageur(): void
    {
        $this->post('/inscription/voyageur', $this->donneesInscription())
            ->assertRedirect(route('voyageur.accueil'));

        $voyageur = User::where('email', 'mamadou@example.com')->first();

        $this->assertNotNull($voyageur);

        $this->assertDatabaseHas('wallet', [
            'utilisateur_id' => $voyageur->id,
            'solde' => 0,
        ]);
    }

    public function test_le_mot_de_passe_du_voyageur_est_correctement_hashe(): void
    {
        $this->post('/inscription/voyageur', $this->donneesInscription());

        $voyageur = User::where('email', 'mamadou@example.com')->first();

        $this->assertNotNull($voyageur);

        $this->assertNotEquals('password123', $voyageur->mot_de_passe_hash);

        $this->assertTrue(
            Hash::check(
                'password123',
                $voyageur->mot_de_passe_hash
            )
        );
    }
}
