<?php

namespace Database\Factories;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Etudiant>
 */
class EtudiantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'matricule' => 'ET'.fake()->unique()->numerify('####'),
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'date_naissance' => fake()->dateTimeBetween('-35 years', '-17 years')->format('Y-m-d'),
            'sexe' => fake()->randomElement(['M', 'F']),
            'cin' => null,
            'telephone' => '06'.fake()->numerify('########'),
            'adresse' => fake()->city(),
            'date_inscription' => now()->toDateString(),
            'statut' => 'actif',
        ];
    }
}
