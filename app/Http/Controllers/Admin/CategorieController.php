<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategorieRequest;
use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * A4 — Catégories : module modèle (CRUD complet) à copier pour les autres modules.
 */
class CategorieController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));

        $categories = Categorie::query()
            ->withCount('formations')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('description', 'like', "%{$recherche}%");
                });
            })
            ->orderBy('nom')
            ->paginate(10)
            ->withQueryString(); // garde ?recherche=... dans les liens de pagination

        return view('admin.categories.index', compact('categories', 'recherche'));
    }

    public function create(): View
    {
        return view('admin.categories.create', ['categorie' => new Categorie]);
    }

    public function store(CategorieRequest $request): RedirectResponse
    {
        Categorie::create($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'La catégorie a été créée.');
    }

    public function show(Categorie $categorie): View
    {
        $categorie->load(['formations' => fn ($query) => $query->orderBy('code')]);

        return view('admin.categories.show', compact('categorie'));
    }

    public function edit(Categorie $categorie): View
    {
        return view('admin.categories.edit', compact('categorie'));
    }

    public function update(CategorieRequest $request, Categorie $categorie): RedirectResponse
    {
        $categorie->update($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'La catégorie a été modifiée.');
    }

    public function destroy(Categorie $categorie): RedirectResponse
    {
        // Une catégorie utilisée par des formations est protégée (restrictOnDelete en base).
        $nombre = $categorie->formations()->count();

        if ($nombre > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', "Impossible de supprimer « {$categorie->nom} » : {$nombre} formation(s) y sont rattachée(s).");
        }

        $categorie->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'La catégorie a été supprimée.');
    }
}
