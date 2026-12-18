<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation serveur commune à la création et à la modification d'une catégorie.
 */
class CategorieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès est déjà contrôlé par le middleware role:admin
    }

    public function rules(): array
    {
        // En modification, la catégorie courante est ignorée pour la règle unique.
        $categorie = $this->route('categorie');

        return [
            'nom' => ['required', 'string', 'max:100', Rule::unique('categories', 'nom')->ignore($categorie)],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
