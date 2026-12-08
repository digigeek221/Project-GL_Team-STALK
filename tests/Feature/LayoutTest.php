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
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee('ThièsGo');
        $response->assertSee('Thiès, Sénégal');
    }

    public function test_le_menu_est_different_pour_un_visiteur(): void
    {
        $response = $this->get('/');
        
        $response->assertSee('Se connecter');
        // On cherche le texte sans l'apostrophe pour éviter le bug HTML
        $response->assertSee('inscrire'); 
    }

    public function test_le_menu_est_different_pour_un_convoyeur(): void
    {
        // On crée un faux convoyeur (sans utiliser la colonne 'role' qui n'existe pas)
        $convoyeur = User::factory()->create(['name' => 'Moussa Ndiaye']);
        
        // On force le rôle dans l'objet pour le test
        $convoyeur->role = 'convoyeur';
        
        $response = $this->actingAs($convoyeur)->get('/');
        
        $response->assertSee('Tableau de bord');
        $response->assertSee('Planifier un voyage');
    }

    public function test_le_menu_est_different_pour_un_voyageur(): void
    {
        // On crée un faux voyageur
        $voyageur = User::factory()->create(['name' => 'Aminata Diallo']);
        
        // On force le rôle dans l'objet pour le test
        $voyageur->role = 'voyageur';
        
        $response = $this->actingAs($voyageur)->get('/');
        
        $response->assertSee('Rechercher un trajet');
        $response->assertSee('Mes réservations');
    }

    public function test_un_message_de_succes_s_affiche(): void
    {
        // On simule un message de succès
        $response = $this->withSession(['succes' => 'Voyage planifié avec succès !'])->get('/');
        
        $response->assertSee('Voyage planifié avec succès !');
    }
}