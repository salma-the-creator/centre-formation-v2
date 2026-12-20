<?php

namespace Tests\Feature;

use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Etudiant;
use App\Models\Inscription;
use App\Models\Presence;

class SeancesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    private function creerGroupe(?int $formateurId = null): Groupe
    {
        $attributs = [
            'date_debut' => '2027-01-01',
            'date_fin' => '2027-03-31',
            'capacite' => 20,
        ];

        if ($formateurId !== null) {
            $attributs['formateur_id'] = $formateurId;
        }

        return Groupe::factory()->create($attributs);
    }

    private function creerSalle(array $attributs = []): Salle
    {
        return Salle::factory()->create(array_merge([
            'capacite' => 50,
            'statut' => 'en_service',
        ], $attributs));
    }

    private function donneesSeance(
        Groupe $groupe,
        Salle $salle,
        array $surcharge = []
    ): array {
        return array_merge([
            'groupe_id' => $groupe->id,
            'salle_id' => $salle->id,
            'date' => '2027-02-10',
            'heure_debut' => '09:00',
            'heure_fin' => '11:00',
            'contenu' => 'Cours de programmation',
            'statut' => 'planifiee',
        ], $surcharge);
    }

    private function creerSeance(
        Groupe $groupe,
        Salle $salle,
        array $surcharge = []
    ): Seance {
        return Seance::create(
            $this->donneesSeance($groupe, $salle, $surcharge)
        );
    }

    public function test_seul_admin_accede_aux_seances(): void
    {
        $this->get('/admin/seances')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin/seances')
            ->assertForbidden();

        $this->actingAs(User::factory()->formateur()->create())
            ->get('/admin/seances')
            ->assertForbidden();
    }

    public function test_la_liste_des_seances_s_affiche(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle();

        $this->creerSeance($groupe, $salle);

        $this->actingAs($this->admin)
            ->get('/admin/seances')
            ->assertOk()
            ->assertSee($groupe->nom);
    }


    public function test_les_filtres_des_seances_fonctionnent(): void
    {
        $groupe1 = $this->creerGroupe();
        $groupe2 = $this->creerGroupe();
        $salle = $this->creerSalle();

        $this->creerSeance($groupe1, $salle, [
            'contenu' => 'Cours PHP',
            'statut' => 'planifiee',
        ]);

        $this->creerSeance($groupe2, $salle, [
            'date' => '2027-02-12',
            'contenu' => 'Cours Flutter',
            'statut' => 'realisee',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/seances?date=2027-02-10&groupe_id=' . $groupe1->id . '&statut=planifiee')
            ->assertOk()
            ->assertViewHas('seances', function ($seances) use ($groupe1) {
                return $seances->total() === 1
                    && $seances->first()->groupe_id === $groupe1->id;
            });
    }

    public function test_la_page_creation_s_affiche(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/seances/create')
            ->assertOk();
    }

    public function test_admin_peut_creer_une_seance(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle();

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance($groupe, $salle))
            ->assertRedirect();

        $this->assertDatabaseHas('seances', [
            'groupe_id' => $groupe->id,
            'salle_id' => $salle->id,
            'date' => '2027-02-10 00:00:00',
            'heure_debut' => '09:00',
            'heure_fin' => '11:00',
            'statut' => 'planifiee',
        ]);
    }

    public function test_les_champs_obligatoires_sont_valides(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/seances', [])
            ->assertSessionHasErrors([
                'groupe_id',
                'salle_id',
                'date',
                'heure_debut',
                'heure_fin',
                'statut',
            ]);

        $this->assertDatabaseCount('seances', 0);
    }

    public function test_heure_fin_doit_etre_apres_heure_debut(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle();

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance(
                $groupe,
                $salle,
                [
                    'heure_debut' => '11:00',
                    'heure_fin' => '09:00',
                ]
            ))
            ->assertSessionHasErrors('heure_fin');

        $this->assertDatabaseCount('seances', 0);
    }

    public function test_la_date_doit_etre_dans_la_periode_du_groupe(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle();

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance(
                $groupe,
                $salle,
                ['date' => '2027-04-10']
            ))
            ->assertSessionHasErrors('date');

        $this->assertDatabaseCount('seances', 0);
    }

    public function test_une_salle_hors_service_ne_peut_pas_accueillir_une_seance(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle(['statut' => 'hors_service']);

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance($groupe, $salle))
            ->assertSessionHasErrors('salle_id');

        $this->assertDatabaseCount('seances', 0);
    }

    public function test_la_capacite_de_la_salle_doit_etre_suffisante(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle(['capacite' => 10]);

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance($groupe, $salle))
            ->assertSessionHasErrors('salle_id');

        $this->assertDatabaseCount('seances', 0);
    }

    public function test_une_salle_ne_peut_pas_avoir_deux_seances_simultanees(): void
    {
        $groupe1 = $this->creerGroupe();
        $groupe2 = $this->creerGroupe();
        $salle = $this->creerSalle();

        $this->creerSeance($groupe1, $salle);

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance($groupe2, $salle))
            ->assertSessionHasErrors('salle_id');

        $this->assertDatabaseCount('seances', 1);
    }

    public function test_un_groupe_ne_peut_pas_avoir_deux_seances_simultanees(): void
    {
        $groupe = $this->creerGroupe();
        $salle1 = $this->creerSalle();
        $salle2 = $this->creerSalle();

        $this->creerSeance($groupe, $salle1);

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance($groupe, $salle2))
            ->assertSessionHasErrors('groupe_id');

        $this->assertDatabaseCount('seances', 1);
    }

    public function test_un_formateur_ne_peut_pas_avoir_deux_seances_simultanees(): void
    {
        $formateur = Formateur::factory()->create();

        $groupe1 = $this->creerGroupe($formateur->id);
        $groupe2 = $this->creerGroupe($formateur->id);

        $salle1 = $this->creerSalle();
        $salle2 = $this->creerSalle();

        $this->creerSeance($groupe1, $salle1);

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance($groupe2, $salle2))
            ->assertSessionHasErrors('groupe_id');

        $this->assertDatabaseCount('seances', 1);
    }

    public function test_une_seance_annulee_ne_bloque_pas_le_creneau(): void
    {
        $groupe1 = $this->creerGroupe();
        $groupe2 = $this->creerGroupe();
        $salle = $this->creerSalle();

        $this->creerSeance($groupe1, $salle, [
            'statut' => 'annulee',
        ]);

        $this->actingAs($this->admin)
            ->post('/admin/seances', $this->donneesSeance($groupe2, $salle))
            ->assertRedirect();

        $this->assertDatabaseCount('seances', 2);
    }

    public function test_les_pages_details_et_modification_s_affichent(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle();
        $seance = $this->creerSeance($groupe, $salle);

        $this->actingAs($this->admin)
            ->get("/admin/seances/{$seance->id}")
            ->assertOk();

        $this->actingAs($this->admin)
            ->get("/admin/seances/{$seance->id}/edit")
            ->assertOk();
    }

    public function test_admin_peut_modifier_une_seance(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle();
        $seance = $this->creerSeance($groupe, $salle);

        $this->actingAs($this->admin)
            ->put("/admin/seances/{$seance->id}", $this->donneesSeance(
                $groupe,
                $salle,
                [
                    'heure_debut' => '14:00',
                    'heure_fin' => '16:00',
                    'contenu' => 'Cours modifié',
                    'statut' => 'realisee',
                ]
            ))
            ->assertRedirect();

        $this->assertDatabaseHas('seances', [
            'id' => $seance->id,
            'heure_debut' => '14:00',
            'heure_fin' => '16:00',
            'contenu' => 'Cours modifié',
            'statut' => 'realisee',
        ]);
    }

    public function test_admin_peut_supprimer_une_seance_sans_presence(): void
    {
        $groupe = $this->creerGroupe();
        $salle = $this->creerSalle();
        $seance = $this->creerSeance($groupe, $salle);

        $this->actingAs($this->admin)
            ->delete("/admin/seances/{$seance->id}")
            ->assertRedirect('/admin/seances')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('seances', [
            'id' => $seance->id,
        ]);
    }
    public function test_une_seance_avec_des_presences_ne_peut_pas_etre_supprimee(): void
{
    $groupe = $this->creerGroupe();
    $salle = $this->creerSalle();
    $seance = $this->creerSeance($groupe, $salle);

    $inscription = Inscription::create([
        'etudiant_id' => Etudiant::factory()->create()->id,
        'groupe_id' => $groupe->id,
        'date_inscription' => now()->toDateString(),
        'montant_convenu' => 2500,
        'statut' => 'confirmee',
    ]);

    Presence::create([
        'inscription_id' => $inscription->id,
        'seance_id' => $seance->id,
        'etat' => 'present',
        'observation' => null,
    ]);

    $this->actingAs($this->admin)
        ->delete("/admin/seances/{$seance->id}")
        ->assertRedirect('/admin/seances')
        ->assertSessionHas('error');

    $this->assertDatabaseHas('seances', [
        'id' => $seance->id,
    ]);

    $this->assertDatabaseHas('presences', [
        'seance_id' => $seance->id,
        'inscription_id' => $inscription->id,
    ]);
}
}
