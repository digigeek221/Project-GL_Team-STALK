<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'role',
    'prenom',
    'nom',
    'date_naissance',
    'telephone',
    'adresse_domicile',
    'email',
    'mot_de_passe_hash',
])]
#[Hidden(['mot_de_passe_hash'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected static function booted(): void
    {
        static::created(function (User $user) {
            if (in_array($user->role, ['convoyeur', 'voyageur'], true)) {
                $user->wallet()->create(['solde' => 0]);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'date_creation' => 'datetime',
            'mot_de_passe_hash' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'mot_de_passe_hash';
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class, 'utilisateur_id');
    }

    public function voiture(): HasOne
    {
        return $this->hasOne(Voiture::class, 'convoyeur_id');
    }

    public function voyages(): HasMany
    {
        return $this->hasMany(Voyage::class, 'convoyeur_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'voyageur_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'destinataire_id');
    }

    public function incidentsSignales(): HasMany
    {
        return $this->hasMany(Incident::class, 'signale_par');
    }

    public function incidentsTraites(): HasMany
    {
        return $this->hasMany(Incident::class, 'traite_par');
    }
}
