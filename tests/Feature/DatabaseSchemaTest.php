<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Voiture;
use App\Models\Voyage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_domain_tables_have_the_expected_columns(): void
    {
        $expectedColumns = [
            'users' => [
                'id', 'role', 'prenom', 'nom', 'date_naissance', 'telephone',
                'adresse_domicile', 'email', 'mot_de_passe_hash', 'date_creation',
            ],
            'voiture' => ['id', 'convoyeur_id', 'marque', 'nombre_places', 'climatisee'],
            'voyage' => [
                'id', 'convoyeur_id', 'voiture_id', 'ville_destination', 'date_heure',
                'type_route', 'prix_par_place', 'distance_km', 'places_restantes',
                'statut', 'date_creation',
            ],
            'reservation' => [
                'id', 'voyage_id', 'voyageur_id', 'date_reservation', 'montant', 'statut',
            ],
            'wallet' => ['id', 'utilisateur_id', 'solde'],
            'transaction_wallet' => [
                'id', 'wallet_id', 'reservation_id', 'type', 'montant', 'date_transaction',
            ],
            'notification' => [
                'id', 'destinataire_id', 'message', 'lue', 'date_notification',
            ],
            'incident' => [
                'id', 'voyage_id', 'signale_par', 'traite_par', 'type', 'description',
                'statut', 'decision', 'date_signalement',
            ],
            'parametre' => ['cle', 'valeur', 'description'],
        ];

        foreach ($expectedColumns as $table => $columns) {
            $this->assertTrue(Schema::hasTable($table), "La table {$table} doit exister.");
            $this->assertSame($columns, Schema::getColumnListing($table), "Colonnes incorrectes pour {$table}.");
        }
    }

    public function test_domain_foreign_keys_and_unique_identifiers_are_created(): void
    {
        $expectedForeignKeys = [
            'voiture' => ['convoyeur_id' => 'users'],
            'voyage' => ['convoyeur_id' => 'users', 'voiture_id' => 'voiture'],
            'reservation' => ['voyage_id' => 'voyage', 'voyageur_id' => 'users'],
            'wallet' => ['utilisateur_id' => 'users'],
            'transaction_wallet' => ['wallet_id' => 'wallet', 'reservation_id' => 'reservation'],
            'notification' => ['destinataire_id' => 'users'],
            'incident' => [
                'voyage_id' => 'voyage',
                'signale_par' => 'users',
                'traite_par' => 'users',
            ],
        ];

        foreach ($expectedForeignKeys as $table => $foreignKeys) {
            $actual = collect(Schema::getForeignKeys($table))
                ->mapWithKeys(fn (array $foreignKey) => [
                    $foreignKey['columns'][0] => $foreignKey['foreign_table'],
                ])
                ->all();

            ksort($actual);
            ksort($foreignKeys);

            $this->assertSame($foreignKeys, $actual, "Clés étrangères incorrectes pour {$table}.");
        }

        foreach (['users' => ['telephone', 'email'], 'wallet' => ['utilisateur_id']] as $table => $columns) {
            $uniqueColumns = collect(Schema::getIndexes($table))
                ->filter(fn (array $index) => $index['unique'])
                ->flatMap(fn (array $index) => $index['columns'])
                ->all();

            foreach ($columns as $column) {
                $this->assertContains($column, $uniqueColumns, "{$table}.{$column} doit être unique.");
            }
        }
    }

    public function test_creating_a_traveler_or_driver_creates_a_wallet(): void
    {
        $traveler = User::factory()->create(['role' => 'voyageur']);
        $driver = User::factory()->create(['role' => 'convoyeur']);

        $this->assertNotNull($traveler->wallet);
        $this->assertSame('0.00', $traveler->wallet->solde);
        $this->assertMatchesRegularExpression('/^\d{9}$/', $traveler->telephone);
        $this->assertNotNull($driver->wallet);
        $this->assertSame('0.00', $driver->wallet->solde);
    }

    public function test_remaining_seats_subtract_only_confirmed_reservations(): void
    {
        $driver = User::factory()->create(['role' => 'convoyeur']);
        $car = Voiture::create([
            'convoyeur_id' => $driver->id,
            'marque' => 'Toyota',
            'nombre_places' => 4,
            'climatisee' => true,
        ]);

        $voyage = Voyage::create([
            'convoyeur_id' => $driver->id,
            'voiture_id' => $car->id,
            'ville_destination' => 'Dakar',
            'date_heure' => now()->addDay(),
            'type_route' => 'NATIONALE',
            'prix_par_place' => 5000,
            'distance_km' => 70,
            'places_restantes' => 4,
            'statut' => 'planifie',
        ]);

        $traveler = User::factory()->create(['role' => 'voyageur']);
        foreach (['confirmee', 'envoyee', 'annulee'] as $status) {
            Reservation::create([
                'voyage_id' => $voyage->id,
                'voyageur_id' => $traveler->id,
                'montant' => 5000,
                'statut' => $status,
            ]);
        }

        $this->assertSame(3, $voyage->placesRestantes());
    }
}
