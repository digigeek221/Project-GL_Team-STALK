<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incident', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voyage_id')->constrained('voyage');
            $table->foreignId('signale_par')->constrained('users');
            $table->foreignId('traite_par')->nullable()->constrained('users');
            $table->enum('type', [
                'PANNE',
                'ACCIDENT',
                'CONDUITE_DANGEREUSE',
                'COMPORTEMENT_INAPPROPRIE',
                'CONTROLE_POLICE',
                'NON_RESPECT_CONDITIONS',
            ]);
            $table->text('description');
            $table->enum('statut', ['SIGNALE', 'EN_TRAITEMENT', 'CLOTURE']);
            $table->text('decision')->nullable();
            $table->dateTime('date_signalement')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incident');
    }
};
