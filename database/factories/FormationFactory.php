<?php

namespace Database\Factories;

use App\Models\Categorie;
use App\Models\Formation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Formation>
 */
class FormationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'F'.fake()->unique()->numerify('###'),
            'intitule' => ucfirst(fake()->words(3, true)),
            'description' => fake()->paragraph(),
            'categorie_id' => Categorie::factory(),
            'duree' => fake()->randomElement([40, 60, 80, 120]),
            'prix' => fake()->randomElement([1500, 2000, 2500, 3000]),
            'niveau' => fake()->randomElement(Formation::NIVEAUX),
            'disponible' => true,
            'archivee' => false,
        ];
    }
}
