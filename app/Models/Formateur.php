<?php

namespace App\Models;

use Database\Factories\FormateurFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id', 'nom', 'prenom', 'telephone', 'specialite', 'diplome',
    'experience', 'tarif_horaire', 'photo', 'statut',
])]
class Formateur extends Model
{
    /** @use HasFactory<FormateurFactory> */
    use HasFactory;

    public const STATUTS = ['actif', 'inactif', 'archive'];

    protected $table = 'formateurs';

    protected function casts(): array
    {
        return [
            'experience' => 'integer',
            'tarif_horaire' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Groupe : modèle du Membre B. */
    public function groupes(): HasMany
    {
        return $this->hasMany(Groupe::class);
    }

    public function getNomCompletAttribute(): string
    {
        return $this->prenom.' '.$this->nom;
    }

    /** URL publique de la photo (nécessite php artisan storage:link). */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }
}
