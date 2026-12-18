<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voiture', function (Blueprint $table) {
            $table->id();
            $table->foreignId('convoyeur_id')->unique()->constrained('users');
            $table->string('marque', 60);
            $table->unsignedTinyInteger('nombre_places');
            $table->boolean('climatisee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voiture');
    }
};
