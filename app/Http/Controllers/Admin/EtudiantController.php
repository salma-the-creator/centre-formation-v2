<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EtudiantRequest;
use App\Models\Etudiant;
use App\Models\Formation;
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
 * A5 — Étudiants : fiche + compte utilisateur (role = etudiant).
 */
class EtudiantController extends Controller
{
    /** Champs de la table etudiants (l'email et le mot de passe vont dans users). */
    private const CHAMPS_FICHE = [
        'matricule', 'nom', 'prenom', 'date_naissance', 'sexe', 'cin',
        'telephone', 'adresse', 'date_inscription', 'statut',
    ];

    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));
        $statut = $request->query('statut');
        $formationId = $request->integer('formation');

        $etudiants = Etudiant::query()
            ->with('user')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('matricule', 'like', "%{$recherche}%");
                });
            })
            ->when(in_array($statut, Etudiant::STATUTS, true), fn ($query) => $query->where('statut', $statut))
            // Filtre par formation : étudiant -> inscriptions -> groupe -> formation.
            // Actif dès que le modèle Groupe (Membre B — B1) est fusionné.
            ->when($formationId && class_exists(Groupe::class), function ($query) use ($formationId) {
                $query->whereHas('inscriptions.groupe', fn ($q) => $q->where('formation_id', $formationId));
            })
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(10)
            ->withQueryString();

        $formations = Formation::orderBy('intitule')->get(['id', 'code', 'intitule']);

        return view('admin.etudiants.index', compact('etudiants', 'formations', 'recherche', 'statut', 'formationId'));
    }

    public function create(): View
    {
        return view('admin.etudiants.create', [
            'etudiant' => new Etudiant([
                'matricule' => Etudiant::prochainMatricule(),
                'date_inscription' => now()->toDateString(),
                'statut' => 'actif',
            ]),
        ]);
    }

    public function store(EtudiantRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $photo = $request->file('photo')?->store('etudiants', 'public');

        try {
            // Compte + fiche : tout est enregistré, ou rien.
            DB::transaction(function () use ($data, $photo) {
                $user = User::create([
                    'name' => $data['prenom'].' '.$data['nom'],
                    'email' => $data['email'],
                    'password' => $data['password'], // haché par le cast du modèle User
                    'role' => User::ROLE_ETUDIANT,
                ]);

                $user->etudiant()->create(Arr::only($data, self::CHAMPS_FICHE) + ['photo' => $photo]);
            });
        } catch (Throwable $e) {
            if ($photo) {
                Storage::disk('public')->delete($photo); // pas de fichier orphelin
            }
            throw $e;
        }

        return redirect()->route('admin.etudiants.index')
            ->with('success', "L'étudiant {$data['prenom']} {$data['nom']} a été créé.");
    }

    public function show(Etudiant $etudiant): View
    {
        $etudiant->load('user', 'inscriptions');

        return view('admin.etudiants.show', compact('etudiant'));
    }

    public function edit(Etudiant $etudiant): View
    {
        $etudiant->load('user');

        return view('admin.etudiants.edit', compact('etudiant'));
    }

    public function update(EtudiantRequest $request, Etudiant $etudiant): RedirectResponse
    {
        $data = $request->validated();
        $anciennePhoto = $etudiant->photo;
        $nouvellePhoto = $request->file('photo')?->store('etudiants', 'public');

        try {
            DB::transaction(function () use ($etudiant, $data, $nouvellePhoto) {
                $etudiant->user->update([
                    'name' => $data['prenom'].' '.$data['nom'],
                    'email' => $data['email'],
                ]);

                $fiche = Arr::only($data, self::CHAMPS_FICHE);
                if ($nouvellePhoto) {
                    $fiche['photo'] = $nouvellePhoto;
                }
                $etudiant->update($fiche);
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

        return redirect()->route('admin.etudiants.show', $etudiant)
            ->with('success', 'La fiche a été modifiée.');
    }

    /**
     * Sans inscription : suppression de la fiche et du compte.
     * Avec inscriptions : le dossier est archivé (historique conservé).
     */
    public function destroy(Etudiant $etudiant): RedirectResponse
    {
        if ($etudiant->inscriptions()->exists()) {
            $etudiant->update(['statut' => 'archive']);

            return redirect()->route('admin.etudiants.index')
                ->with('success', "{$etudiant->nom_complet} a des inscriptions : le dossier a été archivé au lieu d'être supprimé.");
        }

        $photo = $etudiant->photo;

        DB::transaction(function () use ($etudiant) {
            $user = $etudiant->user;
            $etudiant->delete();
            $user->delete();
        });

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()->route('admin.etudiants.index')
            ->with('success', 'Le dossier étudiant a été supprimé.');
    }
}
