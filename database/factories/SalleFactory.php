<?php
namespace Database\Factories;

use App\Models\Salle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Salle>
 */
class SalleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => 'Salle '.fake()->unique()->numerify('###'),

            'capacite' => fake()->randomElement([
                15,
                20,
                25,
                30,
                40,
            ]),

            'type' => fake()->randomElement(Salle::TYPES),

            'equipements' => [
                'Projecteur',
                'Tableau',
                'Ordinateurs',
            ],

            'statut' => 'en_service',
        ];
    }
}
