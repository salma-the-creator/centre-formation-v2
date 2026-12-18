<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\Inscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Les tests marqués « groupes » ont besoin du modèle Groupe et de GroupeFactory (Membre B — B1).
 * Colonnes utilisées : formation_id, formateur_id, nom, capacite, statut (planifie / en_cours / termine).
 */
class InscriptionsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    private function exigerGroupes(): void
    {
        if (! class_exists(Groupe::class)) {
            $this->markTestSkipped('Nécessite le modèle Groupe (Membre B — B1).');
        }
    }

    private function groupe(array $attributs = []): Groupe
    {
        return Groupe::factory()->create(array_merge([
            'formation_id' => Formation::factory()->create(['prix' => 2500])->id,
            'capacite' => 20,
            'statut' => 'planifie',
        ], $attributs));
    }

    private function inscrire(Etudiant $etudiant, Groupe $groupe, array $surcharge = [])
    {
        return $this->actingAs($this->admin)->post('/admin/inscriptions', array_merge([
            'etudiant_id' => $etudiant->id,
            'groupe_id' => $groupe->id,
            'date_inscription' => '2026-10-01',
            'statut' => 'en_attente',
        ], $surcharge));
    }

    private function remplir(Groupe $groupe, int $nombre, string $statut = 'confirmee'): void
    {
        foreach (Etudiant::factory()->count($nombre)->create() as $etudiant) {
            Inscription::create([
                'etudiant_id' => $etudiant->id,
                'groupe_id' => $groupe->id,
                'date_inscription' => now()->toDateString(),
                'montant_convenu' => 2500,
                'statut' => $statut,
            ]);
        }
    }

    // --- Sans groupes ------------------------------------------------------

    public function test_seul_l_admin_gere_les_inscriptions(): void
    {
        $this->get('/admin/inscriptions')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/inscriptions')->assertForbidden();
        $this->actingAs(User::factory()->formateur()->create())->get('/admin/inscriptions/create')->assertForbidden();
    }

    public function test_etape_1_propose_etudiants_actifs_et_formations_disponibles(): void
    {
        Etudiant::factory()->create(['nom' => 'Actif', 'statut' => 'actif']);
        Etudiant::factory()->create(['nom' => 'Archive', 'statut' => 'archive']);
        Formation::factory()->create(['intitule' => 'Ouverte', 'disponible' => true, 'archivee' => false]);
        Formation::factory()->create(['intitule' => 'Fermee', 'disponible' => false]);

        $this->actingAs($this->admin)->get('/admin/inscriptions/create')
            ->assertOk()
            ->assertSee('Actif')->assertDontSee('Archive')
            ->assertSee('Ouverte')->assertDontSee('Fermee')
            ->assertDontSee('Étape 2');
    }

    public function test_la_liste_s_affiche(): void
    {
        $this->actingAs($this->admin)->get('/admin/inscriptions')
            ->assertOk()->assertSee('Aucune inscription trouvée.');
    }

    public function test_champs_obligatoires(): void
    {
        $this->actingAs($this->admin)->post('/admin/inscriptions', [])
            ->assertSessionHasErrors(['etudiant_id', 'groupe_id', 'date_inscription', 'statut']);

        $this->assertSame(0, Inscription::count());
    }

    // --- Avec groupes ------------------------------------------------------

    public function test_etape_2_affiche_les_groupes_ouverts_et_les_places_libres(): void
    {
        $this->exigerGroupes();

        $etudiant = Etudiant::factory()->create();
        $ouvert = $this->groupe(['nom' => 'G01', 'capacite' => 20]);
        $this->groupe(['nom' => 'G99', 'formation_id' => $ouvert->formation_id, 'statut' => 'termine']);
        $this->remplir($ouvert, 3);
        $this->remplir($ouvert, 2, 'annulee'); // les annulées ne comptent pas

        $this->actingAs($this->admin)
            ->get("/admin/inscriptions/create?etudiant_id={$etudiant->id}&formation_id={$ouvert->formation_id}")
            ->assertOk()
            ->assertSee('Étape 2')
            ->assertSee('G01')->assertDontSee('G99')
            ->assertViewHas('groupes', fn ($g) => $g->first()->places_restantes === 17);
    }

    public function test_inscription_enregistree_avec_montant_copie_du_prix(): void
    {
        $this->exigerGroupes();

        $etudiant = Etudiant::factory()->create();
        $groupe = $this->groupe();

        $this->inscrire($etudiant, $groupe, ['observation' => 'Paiement en 3 fois'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $inscription = Inscription::firstOrFail();
        $this->assertSame('2500.00', $inscription->montant_convenu);
        $this->assertSame('en_attente', $inscription->statut);

        // Un changement de prix ultérieur ne touche pas l'inscription.
        $groupe->formation->update(['prix' => 3000]);
        $this->assertSame('2500.00', $inscription->fresh()->montant_convenu);
    }

    public function test_le_montant_envoye_par_le_formulaire_est_ignore(): void
    {
        $this->exigerGroupes();

        $this->inscrire(Etudiant::factory()->create(), $this->groupe(), ['montant_convenu' => 1]);

        $this->assertSame('2500.00', Inscription::firstOrFail()->montant_convenu);
    }

    public function test_doublon_refuse(): void
    {
        $this->exigerGroupes();

        $etudiant = Etudiant::factory()->create();
        $groupe = $this->groupe();
        $this->inscrire($etudiant, $groupe);

        $this->inscrire($etudiant, $groupe)
            ->assertSessionHasErrors(['groupe_id' => 'Cet étudiant est déjà inscrit dans ce groupe.']);

        $this->assertSame(1, Inscription::count());
    }

    public function test_groupe_complet_refuse(): void
    {
        $this->exigerGroupes();

        $groupe = $this->groupe(['nom' => 'G03', 'capacite' => 2]);
        $this->remplir($groupe, 1, 'confirmee');
        $this->remplir($groupe, 1, 'en_attente'); // en attente occupe aussi une place

        $this->inscrire(Etudiant::factory()->create(), $groupe)
            ->assertSessionHasErrors(['groupe_id' => 'Le groupe G03 est complet (2 places).']);

        $this->assertSame(2, Inscription::count());
    }

    public function test_une_annulation_libere_la_place(): void
    {
        $this->exigerGroupes();

        $groupe = $this->groupe(['capacite' => 1]);
        $this->remplir($groupe, 1);
        $occupant = Inscription::firstOrFail();

        $this->actingAs($this->admin)
            ->patch("/admin/inscriptions/{$occupant->id}/statut", ['statut' => 'annulee'])
            ->assertSessionHasNoErrors();

        $this->inscrire(Etudiant::factory()->create(), $groupe)->assertSessionHasNoErrors();

        $this->assertSame(1, Inscription::where('groupe_id', $groupe->id)->occupePlace()->count());
    }

    public function test_reactiver_une_annulee_dans_un_groupe_complet_est_refuse(): void
    {
        $this->exigerGroupes();

        $groupe = $this->groupe(['capacite' => 1]);
        $this->remplir($groupe, 1, 'annulee');
        $annulee = Inscription::firstOrFail();
        $this->remplir($groupe, 1, 'confirmee'); // la place est reprise

        $this->actingAs($this->admin)
            ->patch("/admin/inscriptions/{$annulee->id}/statut", ['statut' => 'confirmee'])
            ->assertSessionHasErrors('groupe_id');

        $this->assertSame('annulee', $annulee->fresh()->statut);
    }

    public function test_reinscrire_apres_annulation_demande_de_reactiver(): void
    {
        $this->exigerGroupes();

        $etudiant = Etudiant::factory()->create();
        $groupe = $this->groupe();
        $this->inscrire($etudiant, $groupe);
        Inscription::firstOrFail()->update(['statut' => 'annulee']);

        $this->inscrire($etudiant, $groupe)->assertSessionHasErrors('groupe_id');

        $this->assertSame(1, Inscription::count());
    }

    public function test_groupe_termine_refuse(): void
    {
        $this->exigerGroupes();

        $this->inscrire(Etudiant::factory()->create(), $this->groupe(['statut' => 'termine']))
            ->assertSessionHasErrors(['groupe_id' => 'Ce groupe n\'accepte plus d\'inscriptions.']);
    }

    public function test_etudiant_archive_refuse(): void
    {
        $this->exigerGroupes();

        $this->inscrire(Etudiant::factory()->create(['statut' => 'archive']), $this->groupe())
            ->assertSessionHasErrors('etudiant_id');
    }

    public function test_un_nouvel_inscrit_ne_peut_pas_etre_annule_a_la_creation(): void
    {
        $this->exigerGroupes();

        $this->inscrire(Etudiant::factory()->create(), $this->groupe(), ['statut' => 'annulee'])
            ->assertSessionHasErrors('statut');
    }

    public function test_liste_detail_et_filtres(): void
    {
        $this->exigerGroupes();

        $sara = Etudiant::factory()->create(['nom' => 'Alami', 'prenom' => 'Sara', 'matricule' => 'ET001']);
        $omar = Etudiant::factory()->create(['nom' => 'Bennani', 'prenom' => 'Omar']);
        $g1 = $this->groupe(['nom' => 'G01']);
        $g2 = $this->groupe(['nom' => 'G02']);
        $this->inscrire($sara, $g1, ['statut' => 'confirmee']);
        $this->inscrire($omar, $g2);

        $this->actingAs($this->admin)->get('/admin/inscriptions')
            ->assertOk()->assertSee('Sara Alami')->assertSee('Omar Bennani');

        $this->actingAs($this->admin)->get('/admin/inscriptions?recherche=ET001')
            ->assertSee('Sara Alami')->assertDontSee('Omar Bennani');

        $this->actingAs($this->admin)->get('/admin/inscriptions?statut=en_attente')
            ->assertSee('Omar Bennani')->assertDontSee('Sara Alami');

        $this->actingAs($this->admin)->get("/admin/inscriptions?formation={$g1->formation_id}")
            ->assertSee('Sara Alami')->assertDontSee('Omar Bennani');

        $inscription = Inscription::where('etudiant_id', $sara->id)->firstOrFail();
        $this->actingAs($this->admin)->get("/admin/inscriptions/{$inscription->id}")
            ->assertOk()->assertSee('G01')->assertSee('2 500,00 DH')->assertSee('Confirmée');
    }
}
