<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_page_affiche_entete_et_pied_de_page(): void
    {
        $response = $this->get('/test-layout');

        $response->assertStatus(200);
        $response->assertSee('ThièsGo');
        $response->assertSee('Thiès, Sénégal');
    }

    public function test_le_menu_est_different_pour_un_visiteur(): void
    {
        $response = $this->get('/test-layout');

        $response->assertSee('Se connecter');
        $response->assertSee('inscrire');
    }

    public function test_le_menu_est_different_pour_un_convoyeur(): void
    {
        $convoyeur = User::factory()->create(['role' => 'convoyeur']);

        $response = $this->actingAs($convoyeur)->get('/test-layout');

        $response->assertSee('Mon espace');
        $response->assertSee('Planifier un voyage');
    }

    public function test_le_menu_est_different_pour_un_voyageur(): void
    {
        $voyageur = User::factory()->create(['role' => 'voyageur']);

        $response = $this->actingAs($voyageur)->get('/test-layout');

        $response->assertSee('Rechercher un voyage');
        $response->assertSee('Ma wallet');
    }

    public function test_un_message_de_succes_s_affiche(): void
    {
        $response = $this->withSession(['succes' => 'Voyage planifié avec succès !'])->get('/test-layout');

        $response->assertSee('Voyage planifié avec succès !');
    }
}
