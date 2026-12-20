<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'groupe_id',
    'salle_id',
    'date',
    'heure_debut',
    'heure_fin',
    'contenu',
    'statut',
])]
class Seance extends Model
{
    protected $table = 'seances';

    public const STATUTS = [
        'planifiee',
        'realisee',
        'annulee',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class);
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }
}
