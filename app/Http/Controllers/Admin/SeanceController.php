<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeanceController extends Controller
{
    public function index(Request $request): View
    {
        $seances = Seance::with([
            'groupe.formation',
            'groupe.formateur',
            'salle',
        ])
            ->when($request->filled('date'), function ($query) use ($request) {
                $query->whereDate('date', $request->date);
            })
            ->when($request->filled('groupe_id'), function ($query) use ($request) {
                $query->where('groupe_id', $request->groupe_id);
            })
            ->when($request->filled('statut'), function ($query) use ($request) {
                $query->where('statut', $request->statut);
            })
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->paginate(15)
            ->withQueryString();

        return view('admin.seances.index', [
            'seances' => $seances,
            'groupes' => Groupe::orderBy('nom')->get(),
            'statuts' => [
                'planifiee' => 'Planifiée',
                'realisee' => 'Réalisée',
                'annulee' => 'Annulée',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.seances.create', [
            'seance' => new Seance([
                'date' => now()->toDateString(),
                'heure_debut' => '09:00',
                'heure_fin' => '11:00',
                'statut' => 'planifiee',
            ]),
            'groupes' => Groupe::with('formateur')
                ->orderBy('nom')
                ->get(),
            'salles' => Salle::where('statut', 'en_service')
                ->orderBy('nom')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->reglesValidation());

        $erreurs = $this->verifierContraintes($data);

        if ($erreurs !== []) {
            return back()->withInput()->withErrors($erreurs);
        }

        $seance = Seance::create($data);

        return redirect()
            ->route('admin.seances.show', $seance)
            ->with('success', 'La séance a été créée avec succès.');
    }

    public function show(Seance $seance): View
    {
        $seance->load([
            'groupe.formation',
            'groupe.formateur',
            'salle',
        ]);

        return view('admin.seances.show', compact('seance'));
    }

    public function edit(Seance $seance): View
    {
        return view('admin.seances.edit', [
            'seance' => $seance,
            'groupes' => Groupe::with('formateur')
                ->orderBy('nom')
                ->get(),
            'salles' => Salle::where(function ($query) use ($seance) {
                $query->where('statut', 'en_service')
                    ->orWhere('id', $seance->salle_id);
            })
                ->orderBy('nom')
                ->get(),
        ]);
    }

    public function update(Request $request, Seance $seance): RedirectResponse
    {
        $data = $request->validate($this->reglesValidation());

        $erreurs = $this->verifierContraintes($data, $seance);

        if ($erreurs !== []) {
            return back()->withInput()->withErrors($erreurs);
        }

        $seance->update($data);

        return redirect()
            ->route('admin.seances.show', $seance)
            ->with('success', 'La séance a été modifiée avec succès.');
    }

    public function destroy(Seance $seance): RedirectResponse
    {
        if ($seance->presences()->exists()) {
            return redirect()
                ->route('admin.seances.index')
                ->with('error', 'Impossible de supprimer une séance ayant déjà des présences enregistrées.');
        }

        $seance->delete();

        return redirect()
            ->route('admin.seances.index')
            ->with('success', 'La séance a été supprimée.');
    }

    private function reglesValidation(): array
    {
        return [
            'groupe_id' => [
                'required',
                'integer',
                'exists:groupes,id',
            ],
            'salle_id' => [
                'required',
                'integer',
                'exists:salles,id',
            ],
            'date' => [
                'required',
                'date',
            ],
            'heure_debut' => [
                'required',
                'date_format:H:i',
            ],
            'heure_fin' => [
                'required',
                'date_format:H:i',
                'after:heure_debut',
            ],
            'contenu' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'statut' => [
                'required',
                Rule::in(Seance::STATUTS),
            ],
        ];
    }

    private function verifierContraintes(
        array $data,
        ?Seance $seance = null
    ): array {
        $erreurs = [];

        $groupe = Groupe::with('formateur')->find($data['groupe_id']);
        $salle = Salle::find($data['salle_id']);

        if (!$groupe || !$salle) {
            return [
                'groupe_id' => 'Le groupe ou la salle sélectionné est introuvable.',
            ];
        }

        // Vérifier les dates du groupe.
        $date = $data['date'];

        if (
            $date < $groupe->date_debut->toDateString()
            || $date > $groupe->date_fin->toDateString()
        ) {
            $erreurs['date'] =
                'La date de la séance doit être comprise dans la période du groupe.';
        }

        // Vérifier la disponibilité de la salle.
        if (
            $data['statut'] !== 'annulee'
            && $salle->statut !== 'en_service'
        ) {
            $erreurs['salle_id'] =
                'Cette salle est actuellement hors service.';
        }

        // Vérifier la capacité pour tout le groupe.
        if ($salle->capacite < $groupe->capacite) {
            $erreurs['salle_id'] =
                'La capacité de la salle est inférieure à celle du groupe.';
        }

        // Une séance annulée ne réserve pas de créneau.
        if ($data['statut'] === 'annulee') {
            return $erreurs;
        }

        // Recherche des séances qui chevauchent le créneau.
        $conflits = Seance::query()
            ->whereDate('date', $data['date'])
            ->where('statut', '!=', 'annulee')
            ->when($seance, function ($query) use ($seance) {
                $query->where('id', '!=', $seance->id);
            })
            ->where('heure_debut', '<', $data['heure_fin'])
            ->where('heure_fin', '>', $data['heure_debut']);

        // Conflit de salle.
        $conflitSalle = (clone $conflits)
            ->where('salle_id', $data['salle_id'])
            ->exists();

        if ($conflitSalle) {
            $erreurs['salle_id'] =
                'Cette salle est déjà réservée sur ce créneau horaire.';
        }

        // Conflit de groupe.
        $conflitGroupe = (clone $conflits)
            ->where('groupe_id', $data['groupe_id'])
            ->exists();

        if ($conflitGroupe) {
            $erreurs['groupe_id'] =
                'Ce groupe possède déjà une séance sur ce créneau.';
        }

        // Conflit de formateur.
        $formateurId = $groupe->formateur_id;

        $conflitFormateur = (clone $conflits)
            ->whereHas('groupe', function ($query) use ($formateurId) {
                $query->where('formateur_id', $formateurId);
            })
            ->exists();

        if ($conflitFormateur) {
            $message = 'Ce formateur possède déjà une séance sur ce créneau.';

            if (isset($erreurs['groupe_id'])) {
                $erreurs['groupe_id'] .= ' ' . $message;
            } else {
                $erreurs['groupe_id'] = $message;
            }
        }

        return $erreurs;
    }
}
