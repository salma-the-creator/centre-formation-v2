<?php

namespace App\Http\Controllers\Formateur;

use App\Http\Controllers\Controller;
use App\Models\Groupe;
use App\Models\Inscription;
use App\Models\Presence;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EspaceFormateurController extends Controller
{
    private function formateurConnecte(Request $request)
    {
        $formateur = $request->user()->formateur;

        abort_if(
            !$formateur,
            403,
            'Aucun profil formateur n’est associé à ce compte.'
        );

        return $formateur;
    }


    public function dashboard(Request $request)
    {
        $formateur = $request->user()->formateur;

        // Un compte formateur sans fiche peut accéder à un tableau de bord vide.
        if (!$formateur) {
            $groupes = collect();
            $seances = collect();

            return view('formateur.dashboard', compact(
                'formateur',
                'groupes',
                'seances'
            ));
        }

        $groupes = Groupe::with([
            'formation',
            'seances' => function ($query) {
                $query->with('salle')->orderBy('date');
            },
        ])
            ->withCount([
                'inscriptions as inscriptions_confirmees_count' => function ($query) {
                    $query->where(
                        'statut',
                        Inscription::STATUT_CONFIRMEE
                    );
                },
            ])
            ->where('formateur_id', $formateur->id)
            ->orderBy('date_debut')
            ->get();

        $seances = Seance::with([
            'groupe.formation',
            'salle',
        ])
            ->whereHas('groupe', function ($query) use ($formateur) {
                $query->where('formateur_id', $formateur->id);
            })
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();

        return view('formateur.dashboard', compact(
            'formateur',
            'groupes',
            'seances'
        ));
    }


    public function show(Request $request, Seance $seance)
    {
        $formateur = $this->formateurConnecte($request);

        // Vérifier que la séance appartient à un groupe du formateur connecté.
        $seance = Seance::with([
            'groupe.formation',
            'salle',
        ])
            ->whereKey($seance->id)
            ->whereHas('groupe', function ($query) use ($formateur) {
                $query->where('formateur_id', $formateur->id);
            })
            ->firstOrFail();

        abort_if(
            $seance->statut === 'annulee',
            403,
            'Impossible de faire l’appel d’une séance annulée.'
        );

        $inscriptions = $seance->groupe
            ->inscriptions()
            ->with('etudiant')
            ->where('statut', Inscription::STATUT_CONFIRMEE)
            ->get();

        $presences = $seance->presences()
            ->get()
            ->keyBy('inscription_id');

        // Statistiques calculées uniquement sur les séances réalisées du groupe.
        $seancesRealisees = Seance::where('groupe_id', $seance->groupe_id)
            ->where('statut', 'realisee')
            ->get();

        $statistiques = [];

        foreach ($inscriptions as $inscription) {
            $presencesRealisees = Presence::where(
                'inscription_id',
                $inscription->id
            )
                ->whereIn(
                    'seance_id',
                    $seancesRealisees->pluck('id')
                )
                ->get();

            $totalSeances = $seancesRealisees->count();

            $absences = $presencesRealisees
                ->where('etat', 'absent')
                ->count();

            $absencesJustifiees = $presencesRealisees
                ->where('etat', 'absence_justifiee')
                ->count();

            $statistiques[$inscription->id] = [
                'total_seances' => $totalSeances,
                'absences' => $absences,
                'absences_justifiees' => $absencesJustifiees,
                'pourcentage_absence' => $totalSeances > 0
                    ? round(($absences / $totalSeances) * 100, 1)
                    : 0,
            ];
        }

        return view('formateur.seances.show', compact(
            'formateur',
            'seance',
            'inscriptions',
            'presences',
            'statistiques'
        ));
    }

    public function enregistrer(Request $request, Seance $seance)
    {
        $formateur = $this->formateurConnecte($request);

        // Vérification de propriété : le formateur ne peut modifier
        // que les présences de ses propres séances.
        $seance = Seance::whereKey($seance->id)
            ->whereHas('groupe', function ($query) use ($formateur) {
                $query->where('formateur_id', $formateur->id);
            })
            ->firstOrFail();

        abort_if(
            $seance->statut === 'annulee',
            403,
            'Impossible de modifier les présences d’une séance annulée.'
        );

        $inscriptionsAutorisees = $seance->groupe
            ->inscriptions()
            ->where('statut', Inscription::STATUT_CONFIRMEE)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->all();

        $validated = $request->validate([
            'presences' => ['required', 'array'],
            'presences.*.etat' => [
                'required',
                Rule::in(Presence::ETATS),
            ],
            'presences.*.observation' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $inscriptionsAutorisees,
            $seance
        ) {
            foreach ($validated['presences'] as $inscriptionId => $donnees) {
                abort_unless(
                    in_array((int) $inscriptionId, $inscriptionsAutorisees, true),
                    403,
                    'Inscription non autorisée pour cette séance.'
                );

                Presence::updateOrCreate(
                    [
                        'inscription_id' => $inscriptionId,
                        'seance_id' => $seance->id,
                    ],
                    [
                        'etat' => $donnees['etat'],
                        'observation' => $donnees['observation'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('formateur.seances.show', $seance)
            ->with('success', 'Les présences ont été enregistrées avec succès.');
    }
}
