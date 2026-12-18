<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\Inscription;
use App\Models\Paiement;
use App\Models\Presence;
use App\Models\Salle;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Les tests qui touchent aux groupes, séances, présences et paiements
 * sont ignorés tant que les modèles du Membre B ne sont pas fusionnés.
 */
class EspaceEtudiantTest extends TestCase
{
    use RefreshDatabase;

    private Etudiant $sara;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sara = Etudiant::factory()->create(['prenom' => 'Sara', 'nom' => 'Alami', 'matricule' => 'ET001']);
    }

    private function exiger(string ...$modeles): void
    {
        foreach ($modeles as $modele) {
            if (! class_exists($modele)) {
                $this->markTestSkipped("Nécessite {$modele} (Membre B).");
            }
        }
    }

    private function inscrire(Etudiant $etudiant, string $intitule, float $prix = 2500, string $statut = 'confirmee'): Inscription
    {
        $groupe = Groupe::factory()->create([
            'formation_id' => Formation::factory()->create(['intitule' => $intitule, 'prix' => $prix])->id,
        ]);

        return Inscription::create([
            'etudiant_id' => $etudiant->id,
            'groupe_id' => $groupe->id,
            'date_inscription' => now()->toDateString(),
            'montant_convenu' => $prix,
            'statut' => $statut,
        ]);
    }

    private function seance(Inscription $inscription, string $date, string $statut = 'planifiee'): Seance
    {
        return Seance::forceCreate([
            'groupe_id' => $inscription->groupe_id,
            'salle_id' => Salle::factory()->create()->id,
            'date' => $date,
            'heure_debut' => '09:00',
            'heure_fin' => '12:00',
            'statut' => $statut,
        ]);
    }

    private function payer(Inscription $inscription, float $montant): void
    {
        Paiement::forceCreate([
            'inscription_id' => $inscription->id,
            'montant' => $montant,
            'date_paiement' => now()->toDateString(),
            'mode' => 'especes',
            'numero_recu' => 'R'.uniqid(),
        ]);
    }

    // --- Accès --------------------------------------------------------------

    public function test_seul_un_etudiant_accede_a_son_espace(): void
    {
        $this->get('/etudiant')->assertRedirect('/login');
        $this->actingAs(User::factory()->admin()->create())->get('/etudiant')->assertForbidden();
        $this->actingAs(User::factory()->formateur()->create())->get('/etudiant/paiements')->assertForbidden();
    }

    public function test_un_compte_etudiant_sans_fiche_est_refuse_proprement(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'etudiant']))
            ->get('/etudiant')
            ->assertForbidden()
            ->assertSee('Aucun dossier étudiant');
    }

    public function test_toutes_les_pages_s_affichent_meme_sans_les_modules_de_b(): void
    {
        $this->actingAs($this->sara->user);

        $this->get('/etudiant')->assertOk()->assertSee('Bonjour Sara')->assertSee('ET001');
        $this->get('/etudiant/formations')->assertOk()->assertSee('aucune formation');
        $this->get('/etudiant/emploi-du-temps')->assertOk();
        $this->get('/etudiant/absences')->assertOk();
        $this->get('/etudiant/paiements')->assertOk();
    }

    public function test_les_routes_ne_prennent_aucun_identifiant_d_etudiant(): void
    {
        $routes = collect(app('router')->getRoutes())
            ->filter(fn ($route) => str_starts_with($route->getName() ?? '', 'etudiant.'));

        $this->assertNotEmpty($routes);
        $routes->each(fn ($route) => $this->assertSame([], $route->parameterNames(), $route->uri()));
    }

    // --- Avec les modules de B -----------------------------------------------

    public function test_formations_suivies_uniquement_les_siennes(): void
    {
        $this->exiger(Groupe::class);

        $this->inscrire($this->sara, 'Laravel');
        $this->inscrire(Etudiant::factory()->create(), 'Comptabilité');

        $this->actingAs($this->sara->user)->get('/etudiant/formations')
            ->assertOk()->assertSee('Laravel')->assertDontSee('Comptabilité');
    }

    public function test_paiements_et_solde_de_sara(): void
    {
        $this->exiger(Groupe::class, Paiement::class);

        // Exemple du cahier des charges : 1 000 + 500 + 700 sur 2 500 DH.
        $inscription = $this->inscrire($this->sara, 'Développement web', 2500);
        $this->payer($inscription, 1000);
        $this->payer($inscription, 500);
        $this->payer($inscription, 700);

        // Un autre étudiant : ses paiements ne doivent jamais apparaître.
        $autre = $this->inscrire(Etudiant::factory()->create(), 'Comptabilité', 2000);
        $this->payer($autre, 1999);

        $this->actingAs($this->sara->user)->get('/etudiant/paiements')
            ->assertOk()
            ->assertSee('2 200,00 DH')   // déjà versé
            ->assertSee('300,00 DH')     // reste à payer
            ->assertDontSee('1 999,00')
            ->assertDontSee('Comptabilité');

        $this->actingAs($this->sara->user)->get('/etudiant')
            ->assertViewHas('finances', fn ($f) => $f->total === 2500.0 && $f->paye === 2200.0 && $f->solde === 300.0);
    }

    public function test_une_inscription_annulee_ne_compte_pas_dans_le_total(): void
    {
        $this->exiger(Groupe::class);

        $this->inscrire($this->sara, 'Laravel', 2500);
        $this->inscrire($this->sara, 'Anglais', 1800, 'annulee');

        $this->actingAs($this->sara->user)->get('/etudiant')
            ->assertViewHas('nbFormations', 1)
            ->assertViewHas('finances', fn ($f) => $f->total === 2500.0);
    }

    public function test_emploi_du_temps_a_venir_et_passe(): void
    {
        $this->exiger(Groupe::class, Seance::class, Salle::class);

        $inscription = $this->inscrire($this->sara, 'Laravel');
        $this->seance($inscription, now()->addDays(2)->toDateString());
        $this->seance($inscription, now()->subDays(3)->toDateString());
        $this->seance($inscription, now()->addDays(4)->toDateString(), 'annulee');

        $autre = $this->inscrire(Etudiant::factory()->create(), 'Comptabilité');
        $this->seance($autre, now()->addDay()->toDateString());

        $this->actingAs($this->sara->user)->get('/etudiant/emploi-du-temps')
            ->assertOk()
            ->assertViewHas('seancesParJour', fn ($jours) => $jours->flatten()->count() === 1)
            ->assertSee('Laravel')->assertDontSee('Comptabilité');

        $this->actingAs($this->sara->user)->get('/etudiant/emploi-du-temps?periode=passees')
            ->assertViewHas('seancesParJour', fn ($jours) => $jours->flatten()->count() === 1);
    }

    public function test_absences_de_l_etudiant(): void
    {
        $this->exiger(Groupe::class, Seance::class, Salle::class, Presence::class);

        $inscription = $this->inscrire($this->sara, 'Laravel');
        foreach (['present', 'absent', 'absence_justifiee', 'retard'] as $i => $etat) {
            Presence::forceCreate([
                'inscription_id' => $inscription->id,
                'seance_id' => $this->seance($inscription, now()->subDays($i + 1)->toDateString(), 'realisee')->id,
                'etat' => $etat,
            ]);
        }

        $this->actingAs($this->sara->user)->get('/etudiant/absences')
            ->assertOk()
            ->assertViewHas('nbAbsences', 2)
            ->assertViewHas('nbJustifiees', 1)
            ->assertViewHas('nbRetards', 1)
            ->assertViewHas('absences', fn ($a) => $a->count() === 3);
    }
}
