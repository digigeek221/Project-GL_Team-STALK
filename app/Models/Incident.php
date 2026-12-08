<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    use HasFactory;

    protected $table = 'incident';

    protected $fillable = [
        'voyage_id',
        'signale_par',
        'traite_par',
        'type',
        'description',
        'statut',
        'decision',
        'date_signalement',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'date_signalement' => 'datetime',
        ];
    }

    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class, 'voyage_id');
    }

    public function signaleur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signale_par');
    }

    public function traitant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traite_par');
    }
}
