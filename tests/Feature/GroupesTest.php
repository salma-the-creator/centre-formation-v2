<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Formateur;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\Inscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    private function creerGroupe(array $attributs = []): Groupe
    {
        return Groupe::factory()->create($attributs);
    }

    private function donneesGroupe(array $surcharge = []): array
    {
        return array_merge([
            'formation_id' => Formation::factory()->create()->id,
            'formateur_id' => Formateur::factory()->create()->id,
            'nom' => 'Groupe Test',
            'date_debut' => '2027-01-10',
            'date_fin' => '2027-04-10',
            'capacite' => 20,
            'statut' => 'planifie',
        ], $surcharge);
    }

    private function inscrire(Groupe $groupe): Inscription
    {
        return Inscription::create([
            'etudiant_id' => Etudiant::factory()->create()->id,
            'groupe_id' => $groupe->id,
            'date_inscription' => now()->toDateString(),
            'montant_convenu' => 2500,
            'statut' => 'confirmee',
        ]);
    }

    public function test_seul_admin_accede_aux_groupes(): void
    {
        $this->get('/admin/groupes')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin/groupes')
            ->assertForbidden();

        $this->actingAs(User::factory()->formateur()->create())
            ->get('/admin/groupes')
            ->assertForbidden();
    }

    public function test_la_liste_des_groupes_s_affiche(): void
    {
        $this->creerGroupe(['nom' => 'Groupe Informatique']);

        $this->actingAs($this->admin)
            ->get('/admin/groupes')
            ->assertOk()
            ->assertSee('Groupe Informatique');
    }

    public function test_recherche_et_filtre_des_groupes(): void
    {
        $this->creerGroupe([
            'nom' => 'Groupe PHP',
            'statut' => 'planifie',
        ]);

        $this->creerGroupe([
            'nom' => 'Groupe Flutter',
            'statut' => 'termine',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/groupes?recherche=PHP&statut=planifie')
            ->assertOk()
            ->assertSee('Groupe PHP')
            ->assertDontSee('Groupe Flutter');
    }

    public function test_la_page_creation_s_affiche(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/groupes/create')
            ->assertOk();
    }

    public function test_admin_peut_creer_un_groupe(): void
    {
        $donnees = $this->donneesGroupe();

        $this->actingAs($this->admin)
            ->post('/admin/groupes', $donnees)
            ->assertRedirect();

        $this->assertDatabaseHas('groupes', [
            'nom' => 'Groupe Test',
            'formation_id' => $donnees['formation_id'],
            'formateur_id' => $donnees['formateur_id'],
            'capacite' => 20,
            'statut' => 'planifie',
        ]);
    }

    public function test_champs_obligatoires_et_statut_sont_valides(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/groupes', [])
            ->assertSessionHasErrors([
                'formation_id',
                'formateur_id',
                'nom',
                'date_debut',
                'date_fin',
                'capacite',
                'statut',
            ]);

        $this->assertDatabaseCount('groupes', 0);
    }

    public function test_date_fin_ne_peut_pas_preceder_date_debut(): void
    {
        $donnees = $this->donneesGroupe([
            'date_debut' => '2027-04-10',
            'date_fin' => '2027-01-10',
        ]);

        $this->actingAs($this->admin)
            ->post('/admin/groupes', $donnees)
            ->assertSessionHasErrors('date_fin');

        $this->assertDatabaseCount('groupes', 0);
    }

    public function test_capacite_doit_etre_positive(): void
    {
        $donnees = $this->donneesGroupe([
            'capacite' => 0,
        ]);

        $this->actingAs($this->admin)
            ->post('/admin/groupes', $donnees)
            ->assertSessionHasErrors('capacite');

        $this->assertDatabaseCount('groupes', 0);
    }

    public function test_admin_peut_modifier_un_groupe(): void
    {
        $groupe = $this->creerGroupe();

        $this->actingAs($this->admin)
            ->put("/admin/groupes/{$groupe->id}", [
                'formation_id' => $groupe->formation_id,
                'formateur_id' => $groupe->formateur_id,
                'nom' => 'Groupe Modifie',
                'date_debut' => '2027-01-10',
                'date_fin' => '2027-05-10',
                'capacite' => 25,
                'statut' => 'en_cours',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('groupes', [
            'id' => $groupe->id,
            'nom' => 'Groupe Modifie',
            'capacite' => 25,
            'statut' => 'en_cours',
        ]);
    }

    public function test_capacite_ne_peut_pas_etre_inferieure_aux_places_occupees(): void
    {
        $groupe = $this->creerGroupe([
            'capacite' => 5,
        ]);

        $this->inscrire($groupe);
        $this->inscrire($groupe);

        $this->actingAs($this->admin)
            ->put("/admin/groupes/{$groupe->id}", [
                'formation_id' => $groupe->formation_id,
                'formateur_id' => $groupe->formateur_id,
                'nom' => $groupe->nom,
                'date_debut' => '2027-01-10',
                'date_fin' => '2027-04-10',
                'capacite' => 1,
                'statut' => 'planifie',
            ])
            ->assertSessionHasErrors('capacite');

        $this->assertSame(5, $groupe->fresh()->capacite);
    }

    public function test_un_groupe_vide_peut_etre_supprime(): void
    {
        $groupe = $this->creerGroupe();

        $this->actingAs($this->admin)
            ->delete("/admin/groupes/{$groupe->id}")
            ->assertRedirect('/admin/groupes')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('groupes', [
            'id' => $groupe->id,
        ]);
    }

    public function test_un_groupe_avec_inscriptions_ne_peut_pas_etre_supprime(): void
    {
        $groupe = $this->creerGroupe();

        $this->inscrire($groupe);

        $this->actingAs($this->admin)
            ->delete("/admin/groupes/{$groupe->id}")
            ->assertRedirect('/admin/groupes')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('groupes', [
            'id' => $groupe->id,
        ]);
    }

    public function test_places_libres_ne_compte_pas_les_inscriptions_annulees(): void
    {
        $groupe = $this->creerGroupe([
            'capacite' => 5,
        ]);

        $this->inscrire($groupe);
        $this->inscrire($groupe);

        $inscriptionAnnulee = $this->inscrire($groupe);
        $inscriptionAnnulee->update(['statut' => 'annulee']);

        $this->assertSame(3, $groupe->placesLibres());
    }
}