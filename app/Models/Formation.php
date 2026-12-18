<?php

namespace App\Models;

use Database\Factories\FormationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'code', 'intitule', 'description', 'categorie_id', 'duree', 'prix',
    'niveau', 'image', 'disponible', 'archivee',
])]
class Formation extends Model
{
    /** @use HasFactory<FormationFactory> */
    use HasFactory;

    public const NIVEAUX = ['debutant', 'intermediaire', 'avance'];

    protected $table = 'formations';

    protected function casts(): array
    {
        return [
            'duree' => 'integer',
            'prix' => 'decimal:2',
            'disponible' => 'boolean',
            'archivee' => 'boolean',
        ];
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    /** Groupe : modèle du Membre B. */
    public function groupes(): HasMany
    {
        return $this->hasMany(Groupe::class);
    }

    public function inscriptions(): HasManyThrough
    {
        return $this->hasManyThrough(Inscription::class, Groupe::class);
    }

    /** Formations visibles dans le catalogue public. */
    public function scopeCatalogue(Builder $query): Builder
    {
        return $query->where('disponible', true)->where('archivee', false);
    }
}
