<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voyage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('convoyeur_id')->constrained('users');
            $table->foreignId('voiture_id')->constrained('voiture');
            $table->string('ville_destination', 100);
            $table->dateTime('date_heure');
            $table->enum('type_route', ['PEAGE', 'NATIONALE']);
            $table->decimal('prix_par_place', 10, 2);
            $table->unsignedInteger('distance_km');
            $table->unsignedTinyInteger('places_restantes');
            $table->enum('statut', ['planifie', 'en_cours', 'termine', 'annule']);
            $table->dateTime('date_creation')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voyage');
    }
};
