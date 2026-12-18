<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Etudiant;
use App\Models\Formateur;
use App\Models\Formation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membre A (A1) — données d'exemple : comptes, catégories, formations F001–F005,
 * formateurs Ahmed / Mohamed / Salma, étudiante ET001 Sara Alami.
 * Appelé par DatabaseSeeder (Membre B) avant les groupes, salles, séances, paiements.
 *
 * Mot de passe de tous les comptes de test : password
 */
class PersonnesCatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // --- Compte administrateur ---------------------------------------
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@centre.ma',
            'password' => $password,
            'role' => User::ROLE_ADMIN,
        ]);

        // --- Catégories --------------------------------------------------
        $categories = collect([
            'Informatique' => 'Développement, bureautique et réseaux.',
            'Langues' => 'Cours de langues étrangères.',
            'Gestion' => 'Comptabilité, gestion et management.',
        ])->map(fn ($description, $nom) => Categorie::create(compact('nom', 'description')));

        // --- Formations F001 à F005 --------------------------------------
        $formations = [
            ['F001', 'Développement web avec Laravel', 'Informatique', 120, 2500, 'intermediaire'],
            ['F002', 'Bureautique (Word, Excel, PowerPoint)', 'Informatique', 60, 1500, 'debutant'],
            ['F003', 'Réseaux informatiques', 'Informatique', 80, 2000, 'intermediaire'],
            ['F004', 'Anglais professionnel', 'Langues', 60, 1800, 'debutant'],
            ['F005', 'Comptabilité générale', 'Gestion', 80, 2200, 'debutant'],
        ];

        foreach ($formations as [$code, $intitule, $categorie, $duree, $prix, $niveau]) {
            Formation::create([
                'code' => $code,
                'intitule' => $intitule,
                'description' => "Formation {$intitule}.",
                'categorie_id' => $categories[$categorie]->id,
                'duree' => $duree,
                'prix' => $prix,
                'niveau' => $niveau,
                'disponible' => true,
                'archivee' => false,
            ]);
        }

        // --- Formateurs --------------------------------------------------
        $formateurs = [
            ['Ahmed', 'Benali', 'ahmed@centre.ma', '0612345601', 'Développement web', 'Master informatique', 8, 250],
            ['Mohamed', 'Tazi', 'mohamed@centre.ma', '0612345602', 'Réseaux et systèmes', 'Ingénieur réseaux', 10, 250],
            ['Salma', 'Idrissi', 'salma@centre.ma', '0612345603', 'Anglais et bureautique', 'Licence anglais', 5, 200],
        ];

        foreach ($formateurs as [$prenom, $nom, $email, $tel, $specialite, $diplome, $exp, $tarif]) {
            $user = User::create([
                'name' => "{$prenom} {$nom}",
                'email' => $email,
                'password' => $password,
                'role' => User::ROLE_FORMATEUR,
            ]);

            Formateur::create([
                'user_id' => $user->id,
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $tel,
                'specialite' => $specialite,
                'diplome' => $diplome,
                'experience' => $exp,
                'tarif_horaire' => $tarif,
                'statut' => 'actif',
            ]);
        }

        // --- Étudiante ET001 Sara Alami ----------------------------------
        $sara = User::create([
            'name' => 'Sara Alami',
            'email' => 'sara.alami@centre.ma',
            'password' => $password,
            'role' => User::ROLE_ETUDIANT,
        ]);

        Etudiant::create([
            'user_id' => $sara->id,
            'matricule' => 'ET001',
            'nom' => 'Alami',
            'prenom' => 'Sara',
            'date_naissance' => '2002-05-14',
            'sexe' => 'F',
            'cin' => 'AB123456',
            'telephone' => '0661234567',
            'adresse' => 'Casablanca',
            'date_inscription' => now()->toDateString(),
            'statut' => 'actif',
        ]);
    }
}
