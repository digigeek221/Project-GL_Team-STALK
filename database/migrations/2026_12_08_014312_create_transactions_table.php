<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_wallet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained('wallet');
            $table->foreignId('reservation_id')->nullable()->constrained('reservation');
            $table->enum('type', [
                'RECHARGE',
                'PAIEMENT',
                'PENALITE',
                'REMBOURSEMENT',
                'GAIN',
            ]);
            $table->decimal('montant', 12, 2);
            $table->dateTime('date_transaction')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_wallet');
    }
};
