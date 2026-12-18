<?php

namespace App\Models;

use Database\Factories\EtudiantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id', 'matricule', 'nom', 'prenom', 'date_naissance', 'sexe', 'cin',
    'telephone', 'adresse', 'photo', 'date_inscription', 'statut',
])]
class Etudiant extends Model
{
    /** @use HasFactory<EtudiantFactory> */
    use HasFactory;

    public const STATUTS = ['actif', 'inactif', 'archive'];

    protected $table = 'etudiants';

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'date_inscription' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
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

    /** Matricule proposé pour un nouvel étudiant : ET001, ET002, ... */
    public static function prochainMatricule(): string
    {
        $max = static::where('matricule', 'like', 'ET%')
            ->pluck('matricule')
            ->map(fn (string $m) => (int) substr($m, 2))
            ->max() ?? 0;

        return 'ET'.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
