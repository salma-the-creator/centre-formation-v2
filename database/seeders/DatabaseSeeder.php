<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Le seeder complet (groupes, salles, séances, paiements) est complété par le Membre B (B3).
     */
    public function run(): void
    {
        $this->call([
            PersonnesCatalogueSeeder::class, // Membre A : comptes, catégories, formations, formateurs, étudiants
        ]);
    }
}
