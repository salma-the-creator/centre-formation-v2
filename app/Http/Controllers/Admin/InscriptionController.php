<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\Inscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * A8 — Inscriptions d'un étudiant dans un groupe.
 *
 * Étape 1 : étudiant + formation  -> groupes ouverts avec places libres.
 * Étape 2 : groupe + tarif         -> enregistrement dans une transaction
 *           avec verrouillage du groupe (lockForUpdate).
 *
 * Places : « en attente » et « confirmée » occupent une place ; « annulée » la libère.
 */
class InscriptionController extends Controller
{
    /**
     * Statuts d'un groupe qui accepte encore des inscriptions.
     * À garder identiques aux valeurs de la migration groupes (Membre B — B4).
     */
    public const STATUTS_GROUPE_OUVERT = ['planifie', 'en_cours'];

    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));
        $statut = $request->query('statut');
        $formationId = $request->integer('formation');

        $inscriptions = Inscription::query()
            ->with(['etudiant', 'groupe.formation'])
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->whereHas('etudiant', function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('matricule', 'like', "%{$recherche}%");
                });
            })
            ->when(in_array($statut, Inscription::STATUTS, true), fn ($query) => $query->where('statut', $statut))
            ->when($formationId && class_exists(Groupe::class), fn ($query) => $query->whereHas('groupe', fn ($q) => $q->where('formation_id', $formationId)))
            ->latest('date_inscription')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $formations = Formation::orderBy('code')->get(['id', 'code', 'intitule']);

        return view('admin.inscriptions.index', compact('inscriptions', 'formations', 'recherche', 'statut', 'formationId'));
    }

    /**
     * Formulaire en deux étapes : sans étudiant + formation, on affiche l'étape 1 ;
     * avec, on affiche les groupes ouverts de la formation et leurs places libres.
     */
    public function create(Request $request): View
    {
        $etudiants = Etudiant::where('statut', 'actif')->orderBy('nom')->orderBy('prenom')
            ->get(['id', 'matricule', 'nom', 'prenom']);
        $formations = Formation::catalogue()->orderBy('code')->get(['id', 'code', 'intitule', 'prix']);

        $etudiant = $etudiants->firstWhere('id', $request->integer('etudiant_id'));
        $formation = $formations->firstWhere('id', $request->integer('formation_id'));

        // Tant que le module Groupes (Membre B — B1) n'est pas fusionné, l'étape 2 est indisponible.
        $groupesDisponibles = class_exists(Groupe::class);

        $groupes = $etudiant && $formation && $groupesDisponibles
            ? $this->groupesOuverts($formation)
            : collect();

        return view('admin.inscriptions.create', compact(
            'etudiants', 'formations', 'etudiant', 'formation', 'groupes', 'groupesDisponibles'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'etudiant_id' => ['required', 'integer', Rule::exists('etudiants', 'id')->where('statut', 'actif')],
            'groupe_id' => ['required', 'integer', 'exists:groupes,id'],
            'date_inscription' => ['required', 'date'],
            'statut' => ['required', Rule::in([Inscription::STATUT_EN_ATTENTE, Inscription::STATUT_CONFIRMEE])],
            'observation' => ['nullable', 'string', 'max:1000'],
        ], [
            'etudiant_id.exists' => 'Cet étudiant n\'existe pas ou n\'est pas actif.',
        ]);

        $inscription = DB::transaction(function () use ($data) {
            // Verrou sur le groupe : deux inscriptions simultanées attendent leur tour,
            // donc la capacité et le doublon sont revérifiés sur des données à jour.
            $groupe = Groupe::with('formation')->lockForUpdate()->findOrFail($data['groupe_id']);

            $this->verifierGroupeOuvert($groupe);

            $existante = Inscription::where('etudiant_id', $data['etudiant_id'])
                ->where('groupe_id', $groupe->id)
                ->first();

            if ($existante) {
                throw ValidationException::withMessages([
                    'groupe_id' => $existante->statut === Inscription::STATUT_ANNULEE
                        ? 'Cet étudiant a une inscription annulée dans ce groupe : modifiez son statut au lieu d\'en créer une nouvelle.'
                        : 'Cet étudiant est déjà inscrit dans ce groupe.',
                ]);
            }

            $this->verifierPlaceLibre($groupe);

            return Inscription::create([
                ...$data,
                // Montant convenu copié depuis le prix actuel de la formation :
                // un changement de prix futur ne modifie pas les inscriptions passées.
                'montant_convenu' => $groupe->formation->prix,
            ]);
        });

        return redirect()->route('admin.inscriptions.show', $inscription)
            ->with('success', 'L\'inscription a été enregistrée.');
    }

    public function show(Inscription $inscription): View
    {
        $inscription->load(['etudiant.user', 'groupe.formation', 'groupe.formateur']);

        return view('admin.inscriptions.show', compact('inscription'));
    }

    /**
     * Changer le statut : confirmer, remettre en attente ou annuler (libère la place).
     * Réactiver une inscription annulée reprend une place : capacité revérifiée sous verrou.
     */
    public function updateStatut(Request $request, Inscription $inscription): RedirectResponse
    {
        $data = $request->validate([
            'statut' => ['required', Rule::in(Inscription::STATUTS)],
            'observation' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($inscription, $data) {
            $reactivation = $inscription->statut === Inscription::STATUT_ANNULEE
                && $data['statut'] !== Inscription::STATUT_ANNULEE;

            if ($reactivation) {
                $groupe = Groupe::lockForUpdate()->findOrFail($inscription->groupe_id);
                $this->verifierGroupeOuvert($groupe);
                $this->verifierPlaceLibre($groupe);
            }

            $inscription->update($data);
        });

        return redirect()->route('admin.inscriptions.show', $inscription)
            ->with('success', 'Statut mis à jour : '.$inscription->statut_libelle.'.');
    }

    /** Groupes ouverts d'une formation, avec le nombre de places libres. */
    private function groupesOuverts(Formation $formation): Collection
    {
        return Groupe::query()
            ->where('formation_id', $formation->id)
            ->whereIn('statut', self::STATUTS_GROUPE_OUVERT)
            ->with('formateur')
            ->withCount(['inscriptions as places_occupees' => fn ($q) => $q->occupePlace()])
            ->orderBy('nom')
            ->get()
            ->each(fn (Groupe $g) => $g->setAttribute('places_restantes', max(0, $g->capacite - $g->places_occupees)));
    }

    private function verifierGroupeOuvert(Groupe $groupe): void
    {
        if (! in_array($groupe->statut, self::STATUTS_GROUPE_OUVERT, true)) {
            throw ValidationException::withMessages([
                'groupe_id' => 'Ce groupe n\'accepte plus d\'inscriptions.',
            ]);
        }
    }

    /** À appeler à l'intérieur de la transaction, après lockForUpdate() sur le groupe. */
    private function verifierPlaceLibre(Groupe $groupe): void
    {
        $occupees = Inscription::where('groupe_id', $groupe->id)->occupePlace()->count();

        if ($occupees >= $groupe->capacite) {
            throw ValidationException::withMessages([
                'groupe_id' => "Le groupe {$groupe->nom} est complet ({$groupe->capacite} places).",
            ]);
        }
    }
}
