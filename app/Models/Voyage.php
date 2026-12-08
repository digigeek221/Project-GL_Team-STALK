<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voyage extends Model
{
    use HasFactory;

    protected $table = 'voyage';

    protected $fillable = [
        'convoyeur_id',
        'voiture_id',
        'ville_destination',
        'date_heure',
        'type_route',
        'prix_par_place',
        'distance_km',
        'places_restantes',
        'statut',
        'date_creation',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'date_heure' => 'datetime',
            'prix_par_place' => 'decimal:2',
            'distance_km' => 'integer',
            'places_restantes' => 'integer',
            'date_creation' => 'datetime',
        ];
    }

    public function convoyeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'convoyeur_id');
    }

    public function voiture(): BelongsTo
    {
        return $this->belongsTo(Voiture::class, 'voiture_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'voyage_id');
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class, 'voyage_id');
    }

    public function placesRestantes(): int
    {
        $capacite = (int) $this->voiture()->value('nombre_places');

        $reservationsConfirmees = $this->reservations()
            ->where('statut', 'confirmee')
            ->count();

        return max(0, $capacite - $reservationsConfirmees);
    }
}
