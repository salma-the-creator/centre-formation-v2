<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FormateurRequest;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

/**
 * A6 — Formateurs : fiche + compte utilisateur (role = formateur).
 * Mêmes règles que les étudiants (A5).
 */
class FormateurController extends Controller
{
    /** Champs de la table formateurs (l'email et le mot de passe vont dans users). */
    private const CHAMPS_FICHE = [
        'nom', 'prenom', 'telephone', 'specialite', 'diplome',
        'experience', 'tarif_horaire', 'statut',
    ];

    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));
        $statut = $request->query('statut');

        $formateurs = Formateur::query()
            ->with('user')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('specialite', 'like', "%{$recherche}%");
                });
            })
            ->when(in_array($statut, Formateur::STATUTS, true), fn ($query) => $query->where('statut', $statut))
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(10)
            ->withQueryString();

        return view('admin.formateurs.index', compact('formateurs', 'recherche', 'statut'));
    }

    public function create(): View
    {
        return view('admin.formateurs.create', [
            'formateur' => new Formateur(['statut' => 'actif', 'experience' => 0]),
        ]);
    }

    public function store(FormateurRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $photo = $request->file('photo')?->store('formateurs', 'public');

        try {
            // Compte + fiche : tout est enregistré, ou rien.
            DB::transaction(function () use ($data, $photo) {
                $user = User::create([
                    'name' => $data['prenom'].' '.$data['nom'],
                    'email' => $data['email'],
                    'password' => $data['password'], // haché par le cast du modèle User
                    'role' => User::ROLE_FORMATEUR,
                ]);

                $user->formateur()->create(Arr::only($data, self::CHAMPS_FICHE) + ['photo' => $photo]);
            });
        } catch (Throwable $e) {
            if ($photo) {
                Storage::disk('public')->delete($photo);
            }
            throw $e;
        }

        return redirect()->route('admin.formateurs.index')
            ->with('success', "Le formateur {$data['prenom']} {$data['nom']} a été créé.");
    }

    public function show(Formateur $formateur): View
    {
        $formateur->load('user');

        // Groupes attribués : disponibles quand le modèle Groupe (Membre B — B1) est fusionné.
        $groupes = class_exists(Groupe::class)
            ? $formateur->groupes()->with('formation')->get()
            : collect();

        return view('admin.formateurs.show', compact('formateur', 'groupes'));
    }

    public function edit(Formateur $formateur): View
    {
        $formateur->load('user');

        return view('admin.formateurs.edit', compact('formateur'));
    }

    public function update(FormateurRequest $request, Formateur $formateur): RedirectResponse
    {
        $data = $request->validated();
        $anciennePhoto = $formateur->photo;
        $nouvellePhoto = $request->file('photo')?->store('formateurs', 'public');

        try {
            DB::transaction(function () use ($formateur, $data, $nouvellePhoto) {
                $formateur->user->update([
                    'name' => $data['prenom'].' '.$data['nom'],
                    'email' => $data['email'],
                ]);

                $fiche = Arr::only($data, self::CHAMPS_FICHE);
                if ($nouvellePhoto) {
                    $fiche['photo'] = $nouvellePhoto;
                }
                $formateur->update($fiche);
            });
        } catch (Throwable $e) {
            if ($nouvellePhoto) {
                Storage::disk('public')->delete($nouvellePhoto);
            }
            throw $e;
        }

        if ($nouvellePhoto && $anciennePhoto) {
            Storage::disk('public')->delete($anciennePhoto);
        }

        return redirect()->route('admin.formateurs.show', $formateur)
            ->with('success', 'La fiche a été modifiée.');
    }

    /**
     * Sans groupe : suppression de la fiche et du compte.
     * Avec des groupes : le formateur est archivé (historique conservé).
     */
    public function destroy(Formateur $formateur): RedirectResponse
    {
        if ($this->aDesGroupes($formateur)) {
            $formateur->update(['statut' => 'archive']);

            return redirect()->route('admin.formateurs.index')
                ->with('success', "{$formateur->nom_complet} a des groupes : le formateur a été archivé au lieu d'être supprimé.");
        }

        $photo = $formateur->photo;

        DB::transaction(function () use ($formateur) {
            $user = $formateur->user;
            $formateur->delete();
            $user->delete();
        });

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()->route('admin.formateurs.index')
            ->with('success', 'Le formateur a été supprimé.');
    }

    private function aDesGroupes(Formateur $formateur): bool
    {
        return class_exists(Groupe::class) && $formateur->groupes()->exists();
    }
}
