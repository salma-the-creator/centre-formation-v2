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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'code', 'intitule', 'description', 'categorie_id', 'duree', 'prix',
    'niveau', 'image', 'disponible', 'archivee',
])]
class Formation extends Model
{
    /** @use HasFactory<FormationFactory> */
    use HasFactory;

    public const NIVEAUX = ['debutant', 'intermediaire', 'avance'];

    /**
     * Statuts d'un groupe qui accepte encore des inscriptions.
     * À garder identiques aux valeurs de la migration groupes (Membre B — B4).
     */
    public const STATUTS_GROUPE_OUVERT = ['planifie', 'en_cours'];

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

    /** URL publique de l'image (nécessite php artisan storage:link). */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    /** Libellé lisible : debutant -> Débutant. */
    public function getNiveauLibelleAttribute(): string
    {
        return ['debutant' => 'Débutant', 'intermediaire' => 'Intermédiaire', 'avance' => 'Avancé'][$this->niveau] ?? $this->niveau;
    }

    /** Code proposé pour une nouvelle formation : F001, F002, ... */
    public static function prochainCode(): string
    {
        $max = static::where('code', 'like', 'F%')
            ->pluck('code')
            ->map(fn (string $c) => (int) substr($c, 1))
            ->max() ?? 0;

        return 'F'.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    /** Formations visibles dans le catalogue public. */
    public function scopeCatalogue(Builder $query): Builder
    {
        return $query->where('disponible', true)->where('archivee', false);
    }

    /**
     * Groupes qui acceptent encore des inscriptions, avec places_restantes calculées.
     * Utilisé par l'inscription (A8) et la fiche publique d'une formation (A9).
     * Vide tant que le modèle Groupe (Membre B — B1) n'est pas fusionné.
     */
    public function groupesOuverts(): Collection
    {
        if (! class_exists(Groupe::class)) {
            return collect();
        }

        return $this->groupes()
            ->whereIn('statut', self::STATUTS_GROUPE_OUVERT)
            ->with('formateur')
            ->withCount(['inscriptions as places_occupees' => fn ($q) => $q->occupePlace()])
            ->orderBy('nom')
            ->get()
            ->each(fn ($g) => $g->setAttribute('places_restantes', max(0, $g->capacite - $g->places_occupees)));
    }
}
