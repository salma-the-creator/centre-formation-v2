<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FormationRequest;
use App\Models\Categorie;
use App\Models\Formation;
use App\Models\Groupe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * A7 — Formations (catalogue).
 * Une formation qui a un historique (des groupes) est archivée, jamais supprimée.
 */
class FormationController extends Controller
{
    /** Filtre « état » de la liste. */
    public const ETATS = [
        'disponible' => 'Disponible',
        'indisponible' => 'Indisponible',
        'archivee' => 'Archivée',
    ];

    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));
        $categorieId = $request->integer('categorie');
        $etat = $request->query('etat');

        $formations = Formation::query()
            ->with('categorie')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('code', 'like', "%{$recherche}%")
                        ->orWhere('intitule', 'like', "%{$recherche}%");
                });
            })
            ->when($categorieId, fn ($query) => $query->where('categorie_id', $categorieId))
            ->when($etat === 'disponible', fn ($query) => $query->where('archivee', false)->where('disponible', true))
            ->when($etat === 'indisponible', fn ($query) => $query->where('archivee', false)->where('disponible', false))
            ->when($etat === 'archivee', fn ($query) => $query->where('archivee', true))
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $categories = Categorie::orderBy('nom')->get(['id', 'nom']);
        $etats = self::ETATS;

        return view('admin.formations.index', compact('formations', 'categories', 'recherche', 'categorieId', 'etat', 'etats'));
    }

    public function create(): View
    {
        return view('admin.formations.create', [
            'formation' => new Formation([
                'code' => Formation::prochainCode(),
                'niveau' => 'debutant',
                'disponible' => true,
                'archivee' => false,
            ]),
            'categories' => Categorie::orderBy('nom')->get(['id', 'nom']),
        ]);
    }

    public function store(FormationRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image'] = $request->file('image')?->store('formations', 'public');

        $formation = Formation::create($data);

        return redirect()->route('admin.formations.show', $formation)
            ->with('success', "La formation {$formation->code} a été créée.");
    }

    public function show(Formation $formation): View
    {
        $formation->load('categorie');

        // Groupes associés : disponibles quand le modèle Groupe (Membre B — B1) est fusionné.
        $groupes = class_exists(Groupe::class)
            ? $formation->groupes()->with('formateur')->withCount('inscriptions')->get()
            : collect();

        return view('admin.formations.show', compact('formation', 'groupes'));
    }

    public function edit(Formation $formation): View
    {
        return view('admin.formations.edit', [
            'formation' => $formation,
            'categories' => Categorie::orderBy('nom')->get(['id', 'nom']),
        ]);
    }

    public function update(FormationRequest $request, Formation $formation): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $ancienneImage = $formation->image;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('formations', 'public');
        }

        $formation->update($data);

        if (isset($data['image']) && $ancienneImage) {
            Storage::disk('public')->delete($ancienneImage);
        }

        return redirect()->route('admin.formations.show', $formation)
            ->with('success', 'La formation a été modifiée.');
    }

    /**
     * Sans historique : suppression.
     * Avec des groupes (donc un historique) : archivage et retrait du catalogue.
     */
    public function destroy(Formation $formation): RedirectResponse
    {
        if ($this->aUnHistorique($formation)) {
            $formation->update(['archivee' => true, 'disponible' => false]);

            return redirect()->route('admin.formations.index')
                ->with('success', "La formation {$formation->code} a un historique : elle a été archivée au lieu d'être supprimée.");
        }

        $image = $formation->image;
        $formation->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.formations.index')
            ->with('success', 'La formation a été supprimée.');
    }

    private function aUnHistorique(Formation $formation): bool
    {
        return class_exists(Groupe::class) && $formation->groupes()->exists();
    }
}
