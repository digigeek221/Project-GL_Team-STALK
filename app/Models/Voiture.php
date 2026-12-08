<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Voiture extends Model
{
    use HasFactory;

    protected $table = 'voiture';

    protected $fillable = [
        'convoyeur_id',
        'marque',
        'nombre_places',
        'climatisee',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'nombre_places' => 'integer',
            'climatisee' => 'boolean',
        ];
    }

    public function convoyeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'convoyeur_id');
    }
}
