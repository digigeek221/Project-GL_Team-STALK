<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transaction_wallet';

    protected $fillable = [
        'wallet_id',
        'reservation_id',
        'type',
        'montant',
        'date_transaction',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_transaction' => 'datetime',
        ];
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }
}
