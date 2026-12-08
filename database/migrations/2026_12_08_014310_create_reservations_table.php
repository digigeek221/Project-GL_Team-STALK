<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voyage_id')->constrained('voyage');
            $table->foreignId('voyageur_id')->constrained('users');
            $table->dateTime('date_reservation')->useCurrent();
            $table->decimal('montant', 10, 2);
            $table->enum('statut', ['envoyee', 'confirmee', 'rejetee', 'annulee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation');
    }
};
