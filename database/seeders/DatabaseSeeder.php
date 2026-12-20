<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            // Membre A : comptes, catégories, formations, formateurs et étudiants
            PersonnesCatalogueSeeder::class,

            // Membre B : groupes, salles, séances et paiements
            ModulesFormationSeeder::class,
        ]);
    }
}