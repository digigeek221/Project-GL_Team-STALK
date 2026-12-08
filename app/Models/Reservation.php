<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservation';

    protected $fillable = [
        'voyage_id',
        'voyageur_id',
        'date_reservation',
        'montant',
        'statut',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'date_reservation' => 'datetime',
            'montant' => 'decimal:2',
        ];
    }

    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class, 'voyage_id');
    }

    public function voyageur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'voyageur_id');
    }
}
