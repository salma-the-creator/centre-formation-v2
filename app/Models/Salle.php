<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'nom',
    'capacite',
    'type',
    'equipements',
    'statut',
])]
class Salle extends Model
{
    use HasFactory;
    protected $table = 'salles';

    public const TYPES = [
        'informatique',
        'cours',
        'conference',
    ];

    public const STATUTS = [
        'en_service',
        'hors_service',
    ];

    protected function casts(): array
    {
        return [
            'capacite' => 'integer',
            'equipements' => 'array',
        ];
    }

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class);
    }
}
