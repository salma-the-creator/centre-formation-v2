<?php

namespace App\Http\Requests;

use App\Models\Formation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FormationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // accès contrôlé par le middleware role:admin
    }

    public function rules(): array
    {
        /** @var Formation|null $formation null en création */
        $formation = $this->route('formation');

        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('formations', 'code')->ignore($formation)],
            'intitule' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'duree' => ['required', 'integer', 'min:1', 'max:2000'],
            'prix' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'niveau' => ['required', Rule::in(Formation::NIVEAUX)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // 2 Mo
            'disponible' => ['required', 'boolean'],
            'archivee' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
            'categorie_id.exists' => 'La catégorie choisie n\'existe pas.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            // Code en majuscules : f006 = F006 pour l'unicité.
            'code' => is_string($this->input('code')) ? strtoupper(trim($this->input('code'))) : $this->input('code'),
            // Accepte la virgule décimale : « 2 500,50 » devient 2500.50.
            'prix' => is_string($this->input('prix'))
                ? str_replace([',', ' '], ['.', ''], $this->input('prix'))
                : $this->input('prix'),
            // Case non cochée = champ absent du formulaire = false.
            'disponible' => $this->boolean('disponible'),
            'archivee' => $this->boolean('archivee'),
        ]);
    }
}
