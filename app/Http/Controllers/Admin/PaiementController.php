<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use App\Models\Paiement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaiementController extends Controller
{
    /**
     * Historique des paiements et inscriptions ayant un solde.
     */
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));

        $paiements = Paiement::with([
            'inscription.etudiant',
            'inscription.groupe.formation',
        ])
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where('numero_recu', 'like', "%{$recherche}%")
                    ->orWhereHas('inscription.etudiant', function ($q) use ($recherche) {
                        $q->where('nom', 'like', "%{$recherche}%")
                            ->orWhere('prenom', 'like', "%{$recherche}%")
                            ->orWhere('matricule', 'like', "%{$recherche}%");
                    });
            })
            ->orderByDesc('date_paiement')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $inscriptions = Inscription::with([
            'etudiant',
            'groupe.formation',
        ])
            ->where('statut', '!=', Inscription::STATUT_ANNULEE)
            ->orderByDesc('date_inscription')
            ->get()
            ->filter(fn($inscription) => $inscription->solde() > 0);

        return view('admin.paiements.index', compact(
            'paiements',
            'inscriptions',
            'recherche'
        ));
    }

    /**
     * Formulaire d'enregistrement d'un paiement.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $inscription = Inscription::with([
            'etudiant',
            'groupe.formation',
        ])->findOrFail($request->query('inscription_id'));

        if ($inscription->statut === Inscription::STATUT_ANNULEE) {
            abort(403, 'Impossible d’enregistrer un paiement pour une inscription annulée.');
        }

        if ($inscription->solde() <= 0) {
            return redirect()->route('admin.paiements.index')->with('warning', 'Cette inscription est déjà entièrement payée.');
        }
        return view('admin.paiements.create', compact('inscription'));
    }

    /**
     * Enregistrer un paiement de manière sécurisée.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'inscription_id' => [
                'required',
                'integer',
                'exists:inscriptions,id',
            ],
            'montant' => [
                'required',
                'numeric',
                'gt:0',
                'max:99999999.99',
            ],
            'date_paiement' => [
                'required',
                'date',
            ],
            'mode' => [
                'required',
                'in:especes,virement,cheque',
            ],
            'observation' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'montant.gt' => 'Le montant du paiement doit être supérieur à zéro.',
        ]);

        $paiement = DB::transaction(function () use ($data) {

            // Verrouiller l'inscription pendant le traitement.
            $inscription = Inscription::query()
                ->whereKey($data['inscription_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($inscription->statut === Inscription::STATUT_ANNULEE) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'inscription_id' => 'Impossible de payer une inscription annulée.',
                ]);
            }

            $solde = $inscription->solde();
            $montant = round((float) $data['montant'], 2);

            if ($montant > $solde) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'montant' => 'Le montant dépasse le solde restant de '
                        . number_format($solde, 2, ',', ' ') . ' DH.',
                ]);
            }

            $paiement = Paiement::create([
                'inscription_id' => $inscription->id,
                'numero_recu' => $this->genererNumeroRecu(),
                'montant' => $montant,
                'date_paiement' => $data['date_paiement'],
                'mode' => $data['mode'],
                'observation' => $data['observation'] ?? null,
            ]);

            return $paiement;
        }, 3);

        return redirect()
            ->route('admin.paiements.show', $paiement)
            ->with('success', 'Le paiement a été enregistré avec succès.');
    }

    /**
     * Consulter un paiement.
     */
    public function show(Paiement $paiement): View
    {
        $paiement->load([
            'inscription.etudiant',
            'inscription.groupe.formation',
        ]);

        return view('admin.paiements.show', compact('paiement'));
    }

    /**
     * Télécharger le reçu au format PDF.
     */
    public function recu(Paiement $paiement)
    {
        $paiement->load([
            'inscription.etudiant',
            'inscription.groupe.formation',
        ]);

        $pdf = Pdf::loadView('admin.paiements.recu', compact('paiement'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('recu-' . $paiement->numero_recu . '.pdf');
    }

    /**
     * Générer un numéro de reçu unique.
     */
    private function genererNumeroRecu(): string
    {
        do {
            $numero = 'REC-' . now()->format('Ymd') . '-'
                . Str::upper(Str::random(8));
        } while (Paiement::where('numero_recu', $numero)->exists());

        return $numero;
    }
}
