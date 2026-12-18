<?php

namespace Database\Factories;

use App\Models\Formateur;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Formateur>
 */
class FormateurFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->formateur(),
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'telephone' => '06'.fake()->numerify('########'),
            'specialite' => fake()->jobTitle(),
            'diplome' => 'Master',
            'experience' => fake()->numberBetween(1, 15),
            'tarif_horaire' => fake()->randomElement([150, 200, 250]),
            'statut' => 'actif',
        ];
    }
}
