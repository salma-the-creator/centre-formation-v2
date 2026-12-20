<?php

namespace Database\Factories;

use App\Models\Formation;
use App\Models\Formateur;
use App\Models\Groupe;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupeFactory extends Factory
{
    public function definition(): array
    {
        $dateDebut = fake()->dateTimeBetween('+1 week', '+2 months');
        $dateFin = (clone $dateDebut)->modify('+3 months');

        return [
            'formation_id' => Formation::factory(),
            'formateur_id' => Formateur::factory(),
            'nom' => 'Groupe '.fake()->unique()->numerify('##'),
            'date_debut' => $dateDebut->format('Y-m-d'),
            'date_fin' => $dateFin->format('Y-m-d'),
            'capacite' => fake()->randomElement([15, 20, 25, 30]),
            'statut' => 'planifie',
        ];
    }
}