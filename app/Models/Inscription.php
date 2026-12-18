<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Relations paiements() / presences() et méthodes solde() / etatPaiement()
 * sont ajoutées par le Membre B (B1).
 */
#[Fillable([
    'etudiant_id', 'groupe_id', 'date_inscription', 'montant_convenu',
    'statut', 'observation',
])]
class Inscription extends Model
{
    public const STATUT_EN_ATTENTE = 'en_attente';

    public const STATUT_CONFIRMEE = 'confirmee';

    public const STATUT_ANNULEE = 'annulee';

    public const STATUTS = [self::STATUT_EN_ATTENTE, self::STATUT_CONFIRMEE, self::STATUT_ANNULEE];

    protected $table = 'inscriptions';

    protected function casts(): array
    {
        return [
            'date_inscription' => 'date',
            'montant_convenu' => 'decimal:2',
        ];
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    /** Groupe : modèle du Membre B. */
    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class);
    }

    public const LIBELLES_STATUT = [
        self::STATUT_EN_ATTENTE => 'En attente',
        self::STATUT_CONFIRMEE => 'Confirmée',
        self::STATUT_ANNULEE => 'Annulée',
    ];

    public function getStatutLibelleAttribute(): string
    {
        return self::LIBELLES_STATUT[$this->statut] ?? $this->statut;
    }

    /** En attente ou confirmée = place occupée dans le groupe. */
    public function scopeOccupePlace(Builder $query): Builder
    {
        return $query->whereIn('statut', [self::STATUT_EN_ATTENTE, self::STATUT_CONFIRMEE]);
    }
}
