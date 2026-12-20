<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Inscription;
use App\Models\Paiement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;

class PaiementsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    private function creerInscription(
        string $statut = 'confirmee',
        float $montant = 2500
    ): Inscription {
        $formateur = Formateur::factory()->create();

        $groupe = Groupe::factory()->create([
            'formateur_id' => $formateur->id,
        ]);

        return Inscription::create([
            'etudiant_id' => Etudiant::factory()->create()->id,
            'groupe_id' => $groupe->id,
            'date_inscription' => now()->toDateString(),
            'montant_convenu' => $montant,
            'statut' => $statut,
        ]);
    }

    private function donneesPaiement(
        Inscription $inscription,
        array $surcharge = []
    ): array {
        return array_merge([
            'inscription_id' => $inscription->id,
            'montant' => 500,
            'date_paiement' => now()->toDateString(),
            'mode' => 'especes',
            'observation' => 'Paiement de test',
        ], $surcharge);
    }

    public function test_seul_admin_accede_aux_paiements(): void
    {
        $this->get('/admin/paiements')
            ->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin/paiements')
            ->assertForbidden();

        $this->actingAs(User::factory()->formateur()->create())
            ->get('/admin/paiements')
            ->assertForbidden();
    }

    public function test_la_liste_des_paiements_s_affiche(): void
    {
        $inscription = $this->creerInscription();

        Paiement::create([
            'inscription_id' => $inscription->id,
            'numero_recu' => 'REC-TEST-001',
            'montant' => 500,
            'date_paiement' => now()->toDateString(),
            'mode' => 'especes',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/paiements')
            ->assertOk()
            ->assertSee('REC-TEST-001');
    }

    public function test_le_formulaire_de_paiement_s_affiche(): void
    {
        $inscription = $this->creerInscription();

        $this->actingAs($this->admin)
            ->get('/admin/paiements/create?inscription_id=' . $inscription->id)
            ->assertOk();
    }

    public function test_admin_peut_enregistrer_un_paiement(): void
    {
        $inscription = $this->creerInscription();

        $this->actingAs($this->admin)
            ->post('/admin/paiements', $this->donneesPaiement($inscription))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('paiements', [
            'inscription_id' => $inscription->id,
            'montant' => 500,
            'mode' => 'especes',
        ]);

        $this->assertSame(2000.0, $inscription->fresh()->solde());
    }

    public function test_un_numero_de_recu_est_genere_automatiquement(): void
    {
        $inscription = $this->creerInscription();

        $this->actingAs($this->admin)
            ->post('/admin/paiements', $this->donneesPaiement($inscription))
            ->assertRedirect();

        $paiement = Paiement::first();

        $this->assertNotNull($paiement);
        $this->assertMatchesRegularExpression(
            '/^REC-\d{8}-[A-Z0-9]{8}$/',
            $paiement->numero_recu
        );
    }

    public function test_un_paiement_ne_peut_pas_avoir_un_montant_nul(): void
    {
        $inscription = $this->creerInscription();

        $this->actingAs($this->admin)
            ->post('/admin/paiements', $this->donneesPaiement(
                $inscription,
                ['montant' => 0]
            ))
            ->assertSessionHasErrors('montant');

        $this->assertDatabaseCount('paiements', 0);
    }

    public function test_un_paiement_ne_peut_pas_avoir_un_montant_negatif(): void
    {
        $inscription = $this->creerInscription();

        $this->actingAs($this->admin)
            ->post('/admin/paiements', $this->donneesPaiement(
                $inscription,
                ['montant' => -100]
            ))
            ->assertSessionHasErrors('montant');

        $this->assertDatabaseCount('paiements', 0);
    }

    public function test_un_paiement_ne_peut_pas_depasser_le_solde(): void
    {
        $inscription = $this->creerInscription();

        $this->actingAs($this->admin)
            ->post('/admin/paiements', $this->donneesPaiement(
                $inscription,
                ['montant' => 3000]
            ))
            ->assertSessionHasErrors('montant');

        $this->assertDatabaseCount('paiements', 0);
    }

    public function test_une_inscription_annulee_ne_peut_pas_etre_payee(): void
    {
        $inscription = $this->creerInscription('annulee');

        $this->actingAs($this->admin)
            ->post('/admin/paiements', $this->donneesPaiement($inscription))
            ->assertSessionHasErrors('inscription_id');

        $this->assertDatabaseCount('paiements', 0);
    }

    public function test_les_modes_de_paiement_doivent_etre_valides(): void
    {
        $inscription = $this->creerInscription();

        $this->actingAs($this->admin)
            ->post('/admin/paiements', $this->donneesPaiement(
                $inscription,
                ['mode' => 'carte']
            ))
            ->assertSessionHasErrors('mode');

        $this->assertDatabaseCount('paiements', 0);
    }

    public function test_une_inscription_entierement_payee_ne_peut_plus_recevoir_de_paiement(): void
    {
        $inscription = $this->creerInscription();

        Paiement::create([
            'inscription_id' => $inscription->id,
            'numero_recu' => 'REC-TEST-002',
            'montant' => 2500,
            'date_paiement' => now()->toDateString(),
            'mode' => 'especes',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/paiements/create?inscription_id=' . $inscription->id)
            ->assertRedirect(route('admin.paiements.index'))
            ->assertSessionHas('warning');
    }

    public function test_les_details_du_paiement_s_affichent(): void
    {
        $inscription = $this->creerInscription();

        $paiement = Paiement::create([
            'inscription_id' => $inscription->id,
            'numero_recu' => 'REC-TEST-003',
            'montant' => 500,
            'date_paiement' => now()->toDateString(),
            'mode' => 'virement',
        ]);

        $this->actingAs($this->admin)
            ->get("/admin/paiements/{$paiement->id}")
            ->assertOk()
            ->assertSee('REC-TEST-003');
    }

    public function test_la_recherche_des_paiements_fonctionne(): void
    {
        $inscription1 = $this->creerInscription();
        $inscription2 = $this->creerInscription();

        Paiement::create([
            'inscription_id' => $inscription1->id,
            'numero_recu' => 'REC-RECHERCHE-001',
            'montant' => 500,
            'date_paiement' => now()->toDateString(),
            'mode' => 'especes',
        ]);

        Paiement::create([
            'inscription_id' => $inscription2->id,
            'numero_recu' => 'REC-AUTRE-002',
            'montant' => 300,
            'date_paiement' => now()->toDateString(),
            'mode' => 'cheque',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/paiements?recherche=REC-RECHERCHE-001')
            ->assertOk()
            ->assertSee('REC-RECHERCHE-001')
            ->assertDontSee('REC-AUTRE-002');
    }
    public function test_le_recu_pdf_peut_etre_genere(): void
{
    $inscription = $this->creerInscription();

    $paiement = Paiement::create([
        'inscription_id' => $inscription->id,
        'numero_recu' => 'REC-PDF-001',
        'montant' => 500,
        'date_paiement' => now()->toDateString(),
        'mode' => 'especes',
    ]);

    $this->actingAs($this->admin)
        ->get("/admin/paiements/{$paiement->id}/recu")
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
}
}
