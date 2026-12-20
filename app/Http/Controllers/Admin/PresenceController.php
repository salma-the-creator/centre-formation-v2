<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\Seance;
use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $seances = Seance::with([
            'groupe.formation',
            'groupe.formateur',
            'salle',
        ])
            ->withCount('presences')
            ->orderByDesc('date')
            ->paginate(15);

        $presences = Presence::with([
            'inscription.etudiant',
            'seance.groupe',
        ])
            ->when($request->filled('recherche'), function ($query) use ($request) {
                $recherche = $request->recherche;

                $query->whereHas('inscription.etudiant', function ($q) use ($recherche) {
                    $q->where('matricule', 'like', "%{$recherche}%")
                      ->orWhere('nom', 'like', "%{$recherche}%")
                      ->orWhere('prenom', 'like', "%{$recherche}%");
                });
            })
            ->latest()
            ->paginate(15);

        return view('admin.presences.index', compact('seances', 'presences'));
    }

    public function show(Seance $seance)
    {
        $seance->load([
            'groupe.formation',
            'groupe.formateur',
            'salle',
        ]);

        $inscriptions = $seance->groupe
            ->inscriptions()
            ->with('etudiant')
            ->where('statut', Inscription::STATUT_CONFIRMEE)
            ->get();

        $presences = $seance->presences()
            ->get()
            ->keyBy('inscription_id');

        return view('admin.presences.show', compact(
            'seance',
            'inscriptions',
            'presences'
        ));
    }

    public function enregistrer(Request $request, Seance $seance)
    {
        $inscriptionsAutorisees = $seance->groupe
            ->inscriptions()
            ->where('statut', Inscription::STATUT_CONFIRMEE)
            ->pluck('id')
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
                if (!in_array((int) $inscriptionId, $inscriptionsAutorisees, true)) {
                    abort(403, 'Inscription non autorisée pour cette séance.');
                }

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
            ->route('admin.presences.show', $seance)
            ->with('success', 'Les présences ont été enregistrées avec succès.');
    }
}
