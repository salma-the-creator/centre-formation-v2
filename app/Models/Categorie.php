<?php

namespace App\Models;

use Database\Factories\CategorieFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nom', 'description'])]
class Categorie extends Model
{
    /** @use HasFactory<CategorieFactory> */
    use HasFactory;

    protected $table = 'categories';

    public function formations(): HasMany
    {
        return $this->hasMany(Formation::class);
    }
}
