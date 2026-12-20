<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'formation_id',
    'formateur_id',
    'nom',
    'date_debut',
    'date_fin',
    'capacite',
    'statut',
])]
class Groupe extends Model
{
    use HasFactory;

    public const STATUTS = [
        'planifie',
        'en_cours',
        'termine',
    ];
    protected $table = 'groupes';

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'capacite' => 'integer',
        ];
    }

    // Un groupe appartient à une formation
    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    // Un groupe appartient à un formateur
    public function formateur(): BelongsTo
    {
        return $this->belongsTo(Formateur::class);
    }

    // Un groupe possède plusieurs inscriptions
    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    // Un groupe possède plusieurs séances
    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class);
    }

    // Calculer les places restantes
    public function placesLibres(): int
    {
        $placesOccupees = $this->inscriptions()
            ->occupePlace()
            ->count();

        return max(0, $this->capacite - $placesOccupees);
    }
}
