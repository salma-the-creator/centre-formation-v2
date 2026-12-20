<?php

namespace Tests\Feature;

use App\Models\Salle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Groupe;
use App\Models\Seance;

class SallesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    private function creerSalle(array $attributs = []): Salle
    {
        return Salle::factory()->create($attributs);
    }

    private function donneesSalle(array $surcharge = []): array
    {
        return array_merge([
            'nom' => 'Salle Test',
            'capacite' => 25,
            'type' => 'informatique',
            'equipements' => 'Ordinateurs, Projecteur, Tableau',
            'statut' => 'en_service',
        ], $surcharge);
    }

    public function test_seul_admin_accede_aux_salles(): void
    {
        $this->get('/admin/salles')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin/salles')
            ->assertForbidden();

        $this->actingAs(User::factory()->formateur()->create())
            ->get('/admin/salles')
            ->assertForbidden();
    }

    public function test_la_liste_des_salles_s_affiche(): void
    {
        $this->creerSalle(['nom' => 'Salle Informatique']);

        $this->actingAs($this->admin)
            ->get('/admin/salles')
            ->assertOk()
            ->assertSee('Salle Informatique');
    }

    public function test_recherche_et_filtres_des_salles(): void
    {
        $this->creerSalle([
            'nom' => 'Salle Informatique',
            'type' => 'informatique',
            'statut' => 'en_service',
        ]);

        $this->creerSalle([
            'nom' => 'Salle Conference',
            'type' => 'conference',
            'statut' => 'hors_service',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/salles?recherche=Informatique&type=informatique&statut=en_service')
            ->assertOk()
            ->assertSee('Salle Informatique')
            ->assertDontSee('Salle Conference');
    }

    public function test_la_page_creation_s_affiche(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/salles/create')
            ->assertOk();
    }

    public function test_admin_peut_creer_une_salle(): void
    {
        $donnees = $this->donneesSalle();

        $this->actingAs($this->admin)
            ->post('/admin/salles', $donnees)
            ->assertRedirect();

        $salle = Salle::where('nom', 'Salle Test')->first();

        $this->assertNotNull($salle);
        $this->assertSame(25, $salle->capacite);
        $this->assertSame('informatique', $salle->type);
        $this->assertSame('en_service', $salle->statut);
        $this->assertSame(
            ['Ordinateurs', 'Projecteur', 'Tableau'],
            $salle->equipements
        );
    }

    public function test_les_equipements_vides_sont_enregistres_comme_null(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/salles', $this->donneesSalle([
                'nom' => 'Salle Sans Equipement',
                'equipements' => '',
            ]))
            ->assertRedirect();

        $salle = Salle::where('nom', 'Salle Sans Equipement')->first();

        $this->assertNotNull($salle);
        $this->assertNull($salle->equipements);
    }

    public function test_les_champs_obligatoires_sont_valides(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/salles', [])
            ->assertSessionHasErrors([
                'nom',
                'capacite',
                'type',
                'statut',
            ]);

        $this->assertDatabaseCount('salles', 0);
    }

    public function test_le_nom_d_une_salle_doit_etre_unique(): void
    {
        $this->creerSalle(['nom' => 'Salle Existante']);

        $this->actingAs($this->admin)
            ->post('/admin/salles', $this->donneesSalle([
                'nom' => 'Salle Existante',
            ]))
            ->assertSessionHasErrors('nom');

        $this->assertDatabaseCount('salles', 1);
    }

    public function test_la_capacite_doit_etre_positive(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/salles', $this->donneesSalle([
                'capacite' => 0,
            ]))
            ->assertSessionHasErrors('capacite');

        $this->assertDatabaseCount('salles', 0);
    }

    public function test_le_type_et_le_statut_doivent_etre_valides(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/salles', $this->donneesSalle([
                'type' => 'invalide',
                'statut' => 'invalide',
            ]))
            ->assertSessionHasErrors(['type', 'statut']);

        $this->assertDatabaseCount('salles', 0);
    }

    public function test_les_pages_details_et_modification_s_affichent(): void
    {
        $salle = $this->creerSalle();

        $this->actingAs($this->admin)
            ->get("/admin/salles/{$salle->id}")
            ->assertOk();

        $this->actingAs($this->admin)
            ->get("/admin/salles/{$salle->id}/edit")
            ->assertOk();
    }

    public function test_admin_peut_modifier_une_salle(): void
    {
        $salle = $this->creerSalle();

        $this->actingAs($this->admin)
            ->put("/admin/salles/{$salle->id}", [
                'nom' => 'Salle Modifiee',
                'capacite' => 40,
                'type' => 'conference',
                'equipements' => 'Microphone, Ecran',
                'statut' => 'hors_service',
            ])
            ->assertRedirect();

        $salle->refresh();

        $this->assertSame('Salle Modifiee', $salle->nom);
        $this->assertSame(40, $salle->capacite);
        $this->assertSame('conference', $salle->type);
        $this->assertSame('hors_service', $salle->statut);
        $this->assertSame(['Microphone', 'Ecran'], $salle->equipements);
    }

    public function test_une_salle_peut_conserver_son_propre_nom_lors_de_la_modification(): void
    {
        $salle = $this->creerSalle(['nom' => 'Salle Unique']);

        $this->actingAs($this->admin)
            ->put("/admin/salles/{$salle->id}", [
                'nom' => 'Salle Unique',
                'capacite' => 30,
                'type' => 'cours',
                'equipements' => '',
                'statut' => 'en_service',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('salles', [
            'id' => $salle->id,
            'nom' => 'Salle Unique',
            'capacite' => 30,
        ]);
    }

    public function test_admin_peut_supprimer_une_salle_vide(): void
    {
        $salle = $this->creerSalle();

        $this->actingAs($this->admin)
            ->delete("/admin/salles/{$salle->id}")
            ->assertRedirect('/admin/salles')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('salles', [
            'id' => $salle->id,
        ]);
    }
    public function test_une_salle_avec_des_seances_ne_peut_pas_etre_supprimee(): void
{
    $salle = $this->creerSalle();

    $groupe = Groupe::factory()->create([
        'date_debut' => '2027-01-01',
        'date_fin' => '2027-03-31',
    ]);

    $seance = Seance::create([
        'groupe_id' => $groupe->id,
        'salle_id' => $salle->id,
        'date' => '2027-02-10',
        'heure_debut' => '09:00',
        'heure_fin' => '11:00',
        'contenu' => 'Cours de programmation',
        'statut' => 'planifiee',
    ]);

    $this->actingAs($this->admin)
        ->delete("/admin/salles/{$salle->id}")
        ->assertRedirect('/admin/salles')
        ->assertSessionHas('error');

    $this->assertDatabaseHas('salles', [
        'id' => $salle->id,
    ]);

    $this->assertDatabaseHas('seances', [
        'id' => $seance->id,
        'salle_id' => $salle->id,
    ]);
}
}
