<?php

namespace App\Http\Controllers;

use App\Mail\MessageContact;
use App\Models\Categorie;
use App\Models\Formation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * A9 — Espace public : accueil, présentation, catalogue, détail d'une formation, contact.
 * Seules les formations du catalogue (disponibles et non archivées) sont visibles.
 */
class SiteController extends Controller
{
    public function accueil(): View
    {
        $formations = Formation::catalogue()->with('categorie')->latest()->take(6)->get();
        $categories = Categorie::whereHas('formations', fn ($q) => $q->catalogue())
            ->withCount(['formations' => fn ($q) => $q->catalogue()])
            ->orderBy('nom')
            ->get();

        return view('public.accueil', compact('formations', 'categories'));
    }

    public function presentation(): View
    {
        return view('public.presentation');
    }

    public function catalogue(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));
        $categorieId = $request->integer('categorie');

        $formations = Formation::catalogue()
            ->with('categorie')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('intitule', 'like', "%{$recherche}%")
                        ->orWhere('description', 'like', "%{$recherche}%");
                });
            })
            ->when($categorieId, fn ($query) => $query->where('categorie_id', $categorieId))
            ->orderBy('intitule')
            ->paginate(9)
            ->withQueryString();

        $categories = Categorie::whereHas('formations', fn ($q) => $q->catalogue())->orderBy('nom')->get(['id', 'nom']);

        return view('public.catalogue', compact('formations', 'categories', 'recherche', 'categorieId'));
    }

    public function formation(Formation $formation): View
    {
        // Une formation archivée ou indisponible n'est pas accessible par son URL.
        abort_unless($formation->disponible && ! $formation->archivee, 404);

        $formation->load('categorie');
        $groupes = $formation->groupesOuverts();

        return view('public.formation', compact('formation', 'groupes'));
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function envoyerContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'sujet' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        Mail::to(config('mail.from.address'))->send(new MessageContact($data));

        return redirect()->route('contact')
            ->with('success', 'Merci, votre message a bien été envoyé. Nous vous répondrons rapidement.');
    }
}
