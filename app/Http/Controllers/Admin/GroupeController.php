<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formateur;
use App\Models\Formation;
use App\Models\Groupe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GroupeController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));
        $statut = $request->query('statut');

        $groupes = Groupe::query()
            ->with(['formation', 'formateur.user'])
            ->withCount(['inscriptions', 'seances'])
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where('nom', 'like', "%{$recherche}%")
                    ->orWhereHas('formation', function ($q) use ($recherche) {
                        $q->where('code', 'like', "%{$recherche}%")
                            ->orWhere('intitule', 'like', "%{$recherche}%");
                    });
            })
            ->when($statut, fn ($query) => $query->where('statut', $statut))
            ->orderBy('date_debut')
            ->paginate(10)
            ->withQueryString();

        return view('admin.groupes.index', [
            'groupes' => $groupes,
            'recherche' => $recherche,
            'statut' => $statut,
            'statuts' => [
                'planifie' => 'Planifié',
                'en_cours' => 'En cours',
                'termine' => 'Terminé',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.groupes.create', [
            'groupe' => new Groupe([
                'date_debut' => now()->toDateString(),
                'date_fin' => now()->toDateString(),
                'capacite' => 20,
                'statut' => 'planifie',
            ]),
            'formations' => Formation::where('archivee', false)
                ->orderBy('code')->get(),
            'formateurs' => Formateur::with('user')
                ->where('statut', 'actif')
                ->orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->reglesValidation());

        $groupe = Groupe::create($data);

        return redirect()->route('admin.groupes.show', $groupe)
            ->with('success', 'Le groupe a été créé.');
    }

    public function show(Groupe $groupe): View
    {
        $groupe->load(['formation', 'formateur.user'])
            ->loadCount(['inscriptions', 'seances']);

        return view('admin.groupes.show', compact('groupe'));
    }

    public function edit(Groupe $groupe): View
    {
        return view('admin.groupes.edit', [
            'groupe' => $groupe,
            'formations' => Formation::where('archivee', false)
                ->orWhere('id', $groupe->formation_id)
                ->orderBy('code')->get(),
            'formateurs' => Formateur::with('user')
                ->where(function ($query) use ($groupe) {
                    $query->where('statut', 'actif')
                        ->orWhere('id', $groupe->formateur_id);
                })
                ->orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, Groupe $groupe): RedirectResponse
    {
        $data = $request->validate($this->reglesValidation());

        $placesOccupees = $groupe->inscriptions()->occupePlace()->count();

        if ($data['capacite'] < $placesOccupees) {
            return back()->withInput()->withErrors([
                'capacite' => "La capacité ne peut pas être inférieure aux {$placesOccupees} places déjà occupées.",
            ]);
        }

        $groupe->update($data);

        return redirect()->route('admin.groupes.show', $groupe)
            ->with('success', 'Le groupe a été modifié.');
    }

    public function destroy(Groupe $groupe): RedirectResponse
    {
        if ($groupe->inscriptions()->exists() || $groupe->seances()->exists()) {
            return redirect()->route('admin.groupes.index')
                ->with('error', 'Impossible de supprimer ce groupe : il possède des inscriptions ou des séances.');
        }

        $groupe->delete();

        return redirect()->route('admin.groupes.index')
            ->with('success', 'Le groupe a été supprimé.');
    }

    private function reglesValidation(): array
    {
        return [
            'formation_id' => ['required', 'integer', 'exists:formations,id'],
            'formateur_id' => ['required', 'integer', 'exists:formateurs,id'],
            'nom' => ['required', 'string', 'max:100'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'capacite' => ['required', 'integer', 'min:1', 'max:65535'],
            'statut' => ['required', Rule::in(Groupe::STATUTS)],
        ];
    }
}
