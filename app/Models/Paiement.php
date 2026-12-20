<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'inscription_id',
    'numero_recu',
    'montant',
    'date_paiement',
    'mode',
    'observation',
])]
class Paiement extends Model
{
    protected $table = 'paiements';

    public const MODES = [
        'especes',
        'virement',
        'cheque',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_paiement' => 'date',
        ];
    }

    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class);
    }
}
