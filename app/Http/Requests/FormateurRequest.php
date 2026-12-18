<?php

namespace App\Http\Requests;

use App\Models\Formateur;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validation de la fiche formateur + de son compte (email, mot de passe).
 */
class FormateurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // accès contrôlé par le middleware role:admin
    }

    public function rules(): array
    {
        /** @var Formateur|null $formateur null en création */
        $formateur = $this->route('formateur');

        return [
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($formateur?->user_id)],
            'telephone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 .\-]{8,20}$/'],
            'specialite' => ['required', 'string', 'max:150'],
            'diplome' => ['nullable', 'string', 'max:150'],
            'experience' => ['required', 'integer', 'min:0', 'max:60'],
            'tarif_horaire' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // 2 Mo
            'statut' => ['required', Rule::in(Formateur::STATUTS)],

            // Mot de passe du compte : seulement à la création
            'password' => $formateur
                ? ['prohibited']
                : ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'telephone.regex' => 'Le numéro de téléphone n\'est pas valide (chiffres, espaces, + autorisés).',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ];
    }

    /** Accepte la virgule décimale : « 150,50 » devient 150.50. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('tarif_horaire'))) {
            $this->merge(['tarif_horaire' => str_replace([',', ' '], ['.', ''], $this->input('tarif_horaire'))]);
        }
    }
}
