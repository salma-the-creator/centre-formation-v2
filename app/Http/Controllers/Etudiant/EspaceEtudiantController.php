<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Inscription;
use App\Models\Paiement;
use App\Models\Presence;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * A9 — Espace étudiant.
 *
 * Toutes les données viennent de auth()->user()->etudiant : aucune route ne prend
 * d'identifiant d'étudiant, donc impossible d'afficher le dossier d'un autre étudiant.
 *
 * Séances, présences et paiements sont des modules du Membre B (B6, B7, B8) :
 * chaque page affiche « pas encore disponible » tant que le modèle n'existe pas.
 * Colonnes utilisées (à garder identiques chez B) :
 *   seances   : groupe_id, salle_id, date, heure_debut, heure_fin, contenu, statut (planifiee / realisee / annulee)
 *   presences : inscription_id, seance_id, etat (present / absent / retard / absence_justifiee), observation
 *   paiements : inscription_id, montant, date_paiement, mode, numero_recu
 */
class EspaceEtudiantController extends Controller
{
    public const ETATS_ABSENCE = ['absent', 'absence_justifiee'];

    public const LIBELLES_ETAT = [
        'present' => 'Présent',
        'absent' => 'Absent',
        'retard' => 'En retard',
        'absence_justifiee' => 'Absence justifiée',
    ];

    public function dashboard(Request $request): View
    {
        $etudiant = $this->etudiant($request);
        $inscriptions = $this->inscriptions($etudiant);
        $actives = $inscriptions->where('statut', '!=', Inscription::STATUT_ANNULEE);

        $finances = $this->finances($actives);
        $prochainesSeances = $this->seances($actives)->filter(fn ($s) => $s->jour->gte(today()))->take(5);
        $nbAbsences = $this->presences($actives)->whereIn('etat', self::ETATS_ABSENCE)->count();

        return view('etudiant.dashboard', [
            'etudiant' => $etudiant,
            'nbFormations' => $actives->count(),
            'finances' => $finances,
            'prochainesSeances' => $prochainesSeances,
            'nbAbsences' => $nbAbsences,
            'modules' => $this->modules(),
        ]);
    }

    public function formations(Request $request): View
    {
        $etudiant = $this->etudiant($request);

        return view('etudiant.formations', [
            'inscriptions' => $this->inscriptions($etudiant),
        ]);
    }

    public function emploiDuTemps(Request $request): View
    {
        $etudiant = $this->etudiant($request);
        $actives = $this->inscriptions($etudiant)->where('statut', '!=', Inscription::STATUT_ANNULEE);
        $avenir = $request->query('periode') !== 'passees';

        $seances = $this->seances($actives)
            ->filter(fn ($s) => $avenir ? $s->jour->gte(today()) : $s->jour->lt(today()));

        if (! $avenir) {
            $seances = $seances->reverse();
        }

        return view('etudiant.emploi-du-temps', [
            'seancesParJour' => $seances->groupBy(fn ($s) => $s->jour->format('Y-m-d')),
            'avenir' => $avenir,
            'disponible' => $this->modules()['seances'],
        ]);
    }

    public function absences(Request $request): View
    {
        $etudiant = $this->etudiant($request);
        $presences = $this->presences($this->inscriptions($etudiant));

        return view('etudiant.absences', [
            'absences' => $presences->where('etat', '!=', 'present')->sortByDesc(fn ($p) => $p->jour)->values(),
            'nbAbsences' => $presences->whereIn('etat', self::ETATS_ABSENCE)->count(),
            'nbJustifiees' => $presences->where('etat', 'absence_justifiee')->count(),
            'nbRetards' => $presences->where('etat', 'retard')->count(),
            'libelles' => self::LIBELLES_ETAT,
            'disponible' => $this->modules()['presences'],
        ]);
    }

    public function paiements(Request $request): View
    {
        $etudiant = $this->etudiant($request);
        $inscriptions = $this->inscriptions($etudiant);
        $paiements = $this->modules()['paiements']
            ? Paiement::whereIn('inscription_id', $inscriptions->pluck('id'))->orderBy('date_paiement')->get()->groupBy('inscription_id')
            : collect();

        $lignes = $inscriptions->map(function (Inscription $inscription) use ($paiements) {
            $versements = $paiements->get($inscription->id, collect());
            $paye = (float) $versements->sum('montant');

            return (object) [
                'inscription' => $inscription,
                'versements' => $versements,
                'paye' => $paye,
                'solde' => max(0, (float) $inscription->montant_convenu - $paye),
            ];
        });

        return view('etudiant.paiements', [
            'lignes' => $lignes,
            'finances' => $this->finances($inscriptions->where('statut', '!=', Inscription::STATUT_ANNULEE)),
            'disponible' => $this->modules()['paiements'],
        ]);
    }

    // ------------------------------------------------------------------

    /** Le dossier de l'étudiant connecté, jamais un autre. */
    private function etudiant(Request $request): Etudiant
    {
        $etudiant = $request->user()->etudiant;

        abort_if($etudiant === null, 403, 'Aucun dossier étudiant n\'est associé à ce compte. Contactez l\'administration.');

        return $etudiant;
    }

    private function inscriptions(Etudiant $etudiant): Collection
    {
        return $etudiant->inscriptions()
            ->with(['groupe.formation', 'groupe.formateur'])
            ->latest('date_inscription')
            ->get();
    }

    /** Séances des groupes de l'étudiant (hors séances annulées), par date et heure. */
    private function seances(Collection $inscriptions): Collection
    {
        if (! $this->modules()['seances'] || $inscriptions->isEmpty()) {
            return collect();
        }

        return Seance::whereIn('groupe_id', $inscriptions->pluck('groupe_id'))
            ->where('statut', '!=', 'annulee')
            ->with(['groupe.formation', 'salle'])
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get()
            // « jour » : date de la séance en objet Carbon, quel que soit le cast du modèle.
            ->each(fn (Seance $s) => $s->setAttribute('jour', Carbon::parse($s->date)));
    }

    private function presences(Collection $inscriptions): Collection
    {
        if (! $this->modules()['presences'] || $inscriptions->isEmpty()) {
            return collect();
        }

        return Presence::whereIn('inscription_id', $inscriptions->pluck('id'))
            ->with('seance.groupe.formation')
            ->get()
            ->each(fn (Presence $p) => $p->setAttribute('jour', Carbon::parse($p->seance->date)));
    }

    /** Total convenu, total versé et solde des inscriptions données. */
    private function finances(Collection $inscriptions): object
    {
        $total = (float) $inscriptions->sum('montant_convenu');
        $paye = $this->modules()['paiements'] && $inscriptions->isNotEmpty()
            ? (float) Paiement::whereIn('inscription_id', $inscriptions->pluck('id'))->sum('montant')
            : 0.0;

        return (object) ['total' => $total, 'paye' => $paye, 'solde' => max(0, $total - $paye)];
    }

    /** Modules du Membre B déjà fusionnés. */
    private function modules(): array
    {
        return [
            'seances' => class_exists(Seance::class),
            'presences' => class_exists(Presence::class),
            'paiements' => class_exists(Paiement::class),
        ];
    }
}
