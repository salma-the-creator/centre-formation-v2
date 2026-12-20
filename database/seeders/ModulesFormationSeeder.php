<?php

namespace Database\Seeders;

use App\Models\Etudiant;
use App\Models\Formateur;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\Inscription;
use App\Models\Paiement;
use App\Models\Salle;
use App\Models\Seance;
use Illuminate\Database\Seeder;
use RuntimeException;

class ModulesFormationSeeder extends Seeder
{
    public function run(): void
    {
        /*
         * Vérifier les données créées par le Membre A.
         * Ce seeder ne crée et ne modifie aucun utilisateur,
         * étudiant, formateur ou formation.
         */

        $formations = Formation::whereIn('code', [
            'F001', 'F002', 'F003', 'F004',
        ])->get()->keyBy('code');

        $formateurs = Formateur::whereIn('user_id', function ($query) {
            $query->select('id')
                ->from('users')
                ->whereIn('email', [
                    'ahmed@centre.ma',
                    'mohamed@centre.ma',
                    'salma@centre.ma',
                ]);
        })->get();

        $formateurs = $formateurs->keyBy(
            fn ($formateur) => $formateur->user->email
        );

        $sara = Etudiant::where('matricule', 'ET001')->first();

        if (
            $formations->count() !== 4 ||
            $sara === null ||
            ! $formateurs->has('ahmed@centre.ma') ||
            ! $formateurs->has('mohamed@centre.ma') ||
            ! $formateurs->has('salma@centre.ma')
        ) {
            throw new RuntimeException(
                'Données du Membre A manquantes. Exécutez d’abord son seeder.'
            );
        }

        /*
         * 1. Création des salles
         */

        $sallesData = [
            [
                'nom' => 'S01',
                'capacite' => 25,
                'type' => 'informatique',
                'equipements' => ['Ordinateurs', 'Vidéoprojecteur'],
                'statut' => 'en_service',
            ],
            [
                'nom' => 'S02',
                'capacite' => 30,
                'type' => 'cours',
                'equipements' => ['Tableau', 'Vidéoprojecteur'],
                'statut' => 'en_service',
            ],
            [
                'nom' => 'S03',
                'capacite' => 40,
                'type' => 'conference',
                'equipements' => ['Microphone', 'Écran'],
                'statut' => 'en_service',
            ],
        ];

        foreach ($sallesData as $data) {
            Salle::updateOrCreate(
                ['nom' => $data['nom']],
                $data
            );
        }

        /*
         * 2. Création des groupes
         */

        $groupesData = [
            [
                'nom' => 'G01',
                'formation' => 'F001',
                'formateur' => 'ahmed@centre.ma',
                'date_debut' => '2027-01-04',
                'date_fin' => '2027-03-31',
                'capacite' => 20,
            ],
            [
                'nom' => 'G02',
                'formation' => 'F002',
                'formateur' => 'salma@centre.ma',
                'date_debut' => '2027-01-05',
                'date_fin' => '2027-02-28',
                'capacite' => 20,
            ],
            [
                'nom' => 'G03',
                'formation' => 'F003',
                'formateur' => 'mohamed@centre.ma',
                'date_debut' => '2027-01-06',
                'date_fin' => '2027-03-15',
                'capacite' => 15,
            ],
            [
                'nom' => 'G04',
                'formation' => 'F004',
                'formateur' => 'salma@centre.ma',
                'date_debut' => '2027-01-07',
                'date_fin' => '2027-02-28',
                'capacite' => 25,
            ],
        ];

        foreach ($groupesData as $data) {
            Groupe::updateOrCreate(
                ['nom' => $data['nom']],
                [
                    'formation_id' => $formations[$data['formation']]->id,
                    'formateur_id' => $formateurs[$data['formateur']]->id,
                    'date_debut' => $data['date_debut'],
                    'date_fin' => $data['date_fin'],
                    'capacite' => $data['capacite'],
                    'statut' => 'planifie',
                ]
            );
        }

        /*
         * 3. Création des séances
         */

        $seancesData = [
            ['G01', 'S01', '2027-01-04', '09:00', '12:00', 'Introduction à Laravel'],
            ['G01', 'S01', '2027-01-11', '09:00', '12:00', 'Routes et contrôleurs'],
            ['G02', 'S02', '2027-01-05', '14:00', '16:00', 'Introduction à Excel'],
            ['G02', 'S02', '2027-01-12', '14:00', '16:00', 'Formules Excel'],
            ['G03', 'S03', '2027-01-06', '09:00', '12:00', 'Introduction aux réseaux'],
            ['G03', 'S03', '2027-01-13', '09:00', '12:00', 'Configuration réseau'],
            ['G04', 'S02', '2027-01-07', '09:00', '11:00', 'Communication professionnelle'],
            ['G04', 'S02', '2027-01-14', '09:00', '11:00', 'Vocabulaire professionnel'],
        ];

        foreach ($seancesData as [
            $nomGroupe,
            $nomSalle,
            $date,
            $debut,
            $fin,
            $contenu,
        ]) {
            $groupe = Groupe::where('nom', $nomGroupe)->firstOrFail();
            $salle = Salle::where('nom', $nomSalle)->firstOrFail();

            Seance::updateOrCreate(
                [
                    'groupe_id' => $groupe->id,
                    'date' => $date,
                    'heure_debut' => $debut,
                ],
                [
                    'salle_id' => $salle->id,
                    'heure_fin' => $fin,
                    'contenu' => $contenu,
                    'statut' => 'planifiee',
                ]
            );
        }

        /*
         * 4. Inscription de Sara au groupe G01
         */

        $groupeSara = Groupe::where('nom', 'G01')->firstOrFail();

        $inscription = Inscription::updateOrCreate(
            [
                'etudiant_id' => $sara->id,
                'groupe_id' => $groupeSara->id,
            ],
            [
                'date_inscription' => '2027-01-04',
                'montant_convenu' => 2500,
                'statut' => 'confirmee',
                'observation' => 'Inscription de démonstration.',
            ]
        );

        /*
         * 5. Paiements de Sara
         */

        $paiements = [
            ['REC-G01-001', 1000, '2027-01-04'],
            ['REC-G01-002', 500, '2027-01-11'],
            ['REC-G01-003', 700, '2027-01-18'],
        ];

        foreach ($paiements as [$numero, $montant, $date]) {
            Paiement::updateOrCreate(
                ['numero_recu' => $numero],
                [
                    'inscription_id' => $inscription->id,
                    'montant' => $montant,
                    'date_paiement' => $date,
                    'mode' => 'especes',
                    'observation' => 'Paiement de démonstration.',
                ]
            );
        }

        $this->command?->info(
            'B3 : groupes, salles, séances, inscription et paiements préparés.'
        );
    }
}
