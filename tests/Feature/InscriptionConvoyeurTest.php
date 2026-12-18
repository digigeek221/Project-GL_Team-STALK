<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InscriptionConvoyeurTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_formulaire_d_inscription_est_accessible_aux_visiteurs(): void
    {
        $this->get(route('inscription.convoyeur'))
            ->assertOk()
            ->assertSee('Créer un compte convoyeur')
            ->assertSee('Adresse de domicile')
            ->assertSee('Marque')
            ->assertSee('Places disponibles')
            ->assertSee('climatisée');
    }

    public function test_l_accueil_propose_un_lien_vers_l_inscription_convoyeur(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('inscription.convoyeur'));
    }

    public function test_une_inscription_cree_le_compte_la_voiture_et_la_wallet_puis_connecte_le_convoyeur(): void
    {
        $this->from(route('inscription.convoyeur'))
            ->post(route('inscription.convoyeur.store'), $this->donneesValides())
            ->assertRedirect(route('convoyeur.accueil'))
            ->assertSessionHas('succes');

        $convoyeur = User::where('email', 'awa@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($convoyeur);
        $this->assertSame('convoyeur', $convoyeur->role);
        $this->assertSame('771234567', $convoyeur->telephone);
        $this->assertTrue(Hash::check('motdepasse-securise', $convoyeur->mot_de_passe_hash));
        $this->assertDatabaseHas('voiture', [
            'convoyeur_id' => $convoyeur->id,
            'marque' => 'Toyota',
            'nombre_places' => 4,
            'climatisee' => true,
        ]);
        $this->assertDatabaseHas('wallet', [
            'utilisateur_id' => $convoyeur->id,
            'solde' => 0,
        ]);
    }

    public function test_les_champs_personnels_obligatoires_sont_valides(): void
    {
        $this->from(route('inscription.convoyeur'))
            ->post(route('inscription.convoyeur.store'), [])
            ->assertRedirect(route('inscription.convoyeur'))
            ->assertSessionHasErrors([
                'prenom', 'nom', 'date_naissance', 'telephone', 'adresse_domicile', 'email',
                'password', 'marque', 'nombre_places', 'climatisee',
            ]);
    }

    public function test_la_date_de_naissance_doit_etre_dans_le_passe(): void
    {
        $this->from(route('inscription.convoyeur'))
            ->post(route('inscription.convoyeur.store'), $this->donneesValides([
                'date_naissance' => now()->addDay()->toDateString(),
            ]))
            ->assertSessionHasErrors('date_naissance');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_le_telephone_est_normalise_et_doit_etre_unique(): void
    {
        $this->from(route('inscription.convoyeur'))
            ->post(route('inscription.convoyeur.store'), $this->donneesValides([
                'telephone' => '+221 77 123 45 67',
            ]))
            ->assertRedirect(route('convoyeur.accueil'));

        $this->assertDatabaseHas('users', ['telephone' => '771234567']);
        auth()->logout();

        $this->from(route('inscription.convoyeur'))
            ->post(route('inscription.convoyeur.store'), $this->donneesValides([
                'email' => 'autre@example.test',
                'telephone' => '77 123 45 67',
            ]))
            ->assertSessionHasErrors('telephone');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_l_adresse_email_doit_etre_valide_et_unique(): void
    {
        User::factory()->create(['email' => 'awa@example.test']);

        $this->from(route('inscription.convoyeur'))
            ->post(route('inscription.convoyeur.store'), $this->donneesValides())
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_le_mot_de_passe_doit_avoir_huit_caracteres_et_etre_confirme(): void
    {
        $this->from(route('inscription.convoyeur'))
            ->post(route('inscription.convoyeur.store'), $this->donneesValides([
                'password' => 'court',
                'password_confirmation' => 'different',
            ]))
            ->assertSessionHasErrors(['password']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_les_informations_de_voiture_sont_validees(): void
    {
        $this->from(route('inscription.convoyeur'))
            ->post(route('inscription.convoyeur.store'), $this->donneesValides([
                'marque' => '',
                'nombre_places' => 0,
                'climatisee' => 'peut-être',
            ]))
            ->assertSessionHasErrors(['marque', 'nombre_places', 'climatisee']);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('voiture', 0);
    }

    private function donneesValides(array $remplacements = []): array
    {
        return array_replace([
            'prenom' => 'Awa',
            'nom' => 'Diop',
            'date_naissance' => '1998-04-12',
            'telephone' => '77 123 45 67',
            'adresse_domicile' => 'Thiès',
            'email' => 'awa@example.test',
            'password' => 'motdepasse-securise',
            'password_confirmation' => 'motdepasse-securise',
            'marque' => 'Toyota',
            'nombre_places' => 4,
            'climatisee' => '1',
        ], $remplacements);
    }
}
