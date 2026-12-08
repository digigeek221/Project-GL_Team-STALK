<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destinataire_id')->constrained('users');
            $table->string('message', 500);
            $table->boolean('lue')->default(false);
            $table->dateTime('date_notification')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification');
    }
};
