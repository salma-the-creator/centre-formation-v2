<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Formateur;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\Inscription;
use App\Models\Paiement;
use App\Models\Presence;
use App\Models\Seance;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'etudiants' => Etudiant::where('statut', 'actif')->count(),
            'formateurs' => Formateur::where('statut', 'actif')->count(),
            'formations' => Formation::where('archivee', false)->count(),
            'groupes' => Groupe::whereIn('statut', ['planifie', 'en_cours'])->count(),
            'seances' => Seance::count(),
            'seances_a_venir' => Seance::where('statut', 'planifiee')
                ->whereDate('date', '>=', today())
                ->count(),
        ];

        // Statistiques des inscriptions
        $inscriptions = [
            'confirmees' => Inscription::where(
                'statut',
                Inscription::STATUT_CONFIRMEE
            )->count(),

            'en_attente' => Inscription::where(
                'statut',
                Inscription::STATUT_EN_ATTENTE
            )->count(),

            'annulees' => Inscription::where(
                'statut',
                Inscription::STATUT_ANNULEE
            )->count(),
        ];

        // Statistiques financières
        $totalEncaisse = (float) Paiement::sum('montant');

        $inscriptionsAvecPaiements = Inscription::where(
            'statut',
            Inscription::STATUT_CONFIRMEE
        )->withSum('paiements', 'montant')->get();

        $soldeRestant = $inscriptionsAvecPaiements->sum(
            fn ($inscription) => max(
                0,
                (float) $inscription->montant_convenu
                - (float) ($inscription->paiements_sum_montant ?? 0)
            )
        );

        $finances = [
            'encaisse' => $totalEncaisse,
            'solde_restant' => $soldeRestant,
        ];

        // Statistiques des présences
        $presencesParEtat = Presence::selectRaw('etat, COUNT(*) as total')
            ->groupBy('etat')
            ->pluck('total', 'etat');

        $presences = [
            'present' => (int) ($presencesParEtat['present'] ?? 0),
            'absent' => (int) ($presencesParEtat['absent'] ?? 0),
            'retard' => (int) ($presencesParEtat['retard'] ?? 0),
            'absence_justifiee' => (int) ($presencesParEtat['absence_justifiee'] ?? 0),
        ];

        // Activité récente
        $derniersPaiements = Paiement::with([
            'inscription.etudiant',
        ])
            ->latest('date_paiement')
            ->latest('id')
            ->take(5)
            ->get();

        $dernieresInscriptions = Inscription::with([
            'etudiant',
            'groupe.formation',
        ])
            ->latest('date_inscription')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'inscriptions',
            'finances',
            'presences',
            'derniersPaiements',
            'dernieresInscriptions'
        ));
    }
}