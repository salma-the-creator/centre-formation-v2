<?php

namespace App\Http\Requests;

use App\Models\Etudiant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validation de la fiche étudiant + de son compte (email, mot de passe).
 */
class EtudiantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // accès contrôlé par le middleware role:admin
    }

    public function rules(): array
    {
        /** @var Etudiant|null $etudiant null en création */
        $etudiant = $this->route('etudiant');

        return [
            // Obligatoires
            'matricule' => ['required', 'string', 'max:20', Rule::unique('etudiants', 'matricule')->ignore($etudiant)],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($etudiant?->user_id)],
            'telephone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 .\-]{8,20}$/'],
            'date_inscription' => ['required', 'date'],
            'statut' => ['required', Rule::in(Etudiant::STATUTS)],

            // Facultatifs
            'sexe' => ['nullable', Rule::in(['M', 'F'])],
            'cin' => ['nullable', 'string', 'max:20', Rule::unique('etudiants', 'cin')->ignore($etudiant)],
            'adresse' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // 2 Mo

            // Mot de passe du compte : seulement à la création
            'password' => $etudiant
                ? ['prohibited']
                : ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'date_naissance.before' => 'La date de naissance doit être dans le passé.',
            'telephone.regex' => 'Le numéro de téléphone n\'est pas valide (chiffres, espaces, + autorisés).',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ];
    }

    /**
     * CIN en majuscules (ab123 = AB123 pour l'unicité).
     * Une CIN vide devient NULL grâce au middleware ConvertEmptyStringsToNull.
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('cin')) {
            $this->merge(['cin' => strtoupper(trim($this->input('cin')))]);
        }
    }
}
