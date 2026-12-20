<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'inscription_id',
    'seance_id',
    'etat',
    'observation',
])]
class Presence extends Model
{
    protected $table = 'presences';

    public const ETATS = [
        'present',
        'absent',
        'retard',
        'absence_justifiee',
    ];

    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class);
    }

    public function seance(): BelongsTo
    {
        return $this->belongsTo(Seance::class);
    }
}
