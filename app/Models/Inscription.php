<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'etudiant_id',
    'groupe_id',
    'date_inscription',
    'montant_convenu',
    'statut',
    'observation',
])]
class Inscription extends Model
{
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_CONFIRMEE = 'confirmee';
    public const STATUT_ANNULEE = 'annulee';

    public const STATUTS = [
        self::STATUT_EN_ATTENTE,
        self::STATUT_CONFIRMEE,
        self::STATUT_ANNULEE,
    ];

    public const LIBELLES_STATUT = [
        self::STATUT_EN_ATTENTE => 'En attente',
        self::STATUT_CONFIRMEE => 'Confirmée',
        self::STATUT_ANNULEE => 'Annulée',
    ];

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

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }

    public function getStatutLibelleAttribute(): string
    {
        return self::LIBELLES_STATUT[$this->statut] ?? $this->statut;
    }

    public function scopeOccupePlace(Builder $query): Builder
    {
        return $query->whereIn('statut', [
            self::STATUT_EN_ATTENTE,
            self::STATUT_CONFIRMEE,
        ]);
    }

    // Montant restant à payer
    public function solde(): float
    {
        $totalPaye = (float) $this->paiements()->sum('montant');

        return max(0, round((float) $this->montant_convenu - $totalPaye, 2));
    }

    // État du paiement
    public function etatPaiement(): string
    {
        $totalPaye = (float) $this->paiements()->sum('montant');
        $montantConvenu = (float) $this->montant_convenu;

        if ($totalPaye <= 0) {
            return 'Non payé';
        }

        if ($totalPaye >= $montantConvenu) {
            return 'Payé';
        }

        return 'Partiel';
    }
}
