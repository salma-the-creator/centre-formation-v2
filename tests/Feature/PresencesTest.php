<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Inscription;
use App\Models\Presence;
use App\Models\Salle;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresencesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    private function creerGroupe(): Groupe
    {
        return Groupe::factory()->create([
            'date_debut' => '2027-01-01',
            'date_fin' => '2027-03-31',
            'capacite' => 20,
        ]);
    }

    private function creerSalle(): Salle
    {
        return Salle::factory()->create([
            'capacite' => 50,
            'statut' => 'en_service',
        ]);
    }

    private function creerSeance(Groupe $groupe): Seance
    {
        return Seance::create([
            'groupe_id' => $groupe->id,
            'salle_id' => $this->creerSalle()->id,
            'date' => '2027-02-10',
            'heure_debut' => '09:00',
            'heure_fin' => '11:00',
            'contenu' => 'Cours de programmation',
            'statut' => 'planifiee',
        ]);
    }

    private function creerInscription(
        Groupe $groupe,
        string $statut = 'confirmee'
    ): Inscription {
        return Inscription::create([
            'etudiant_id' => Etudiant::factory()->create()->id,
            'groupe_id' => $groupe->id,
            'date_inscription' => now()->toDateString(),
            'montant_convenu' => 2500,
            'statut' => $statut,
        ]);
    }

    private function donneesPresence(
        Inscription $inscription,
        string $etat = 'present',
        ?string $observation = null
    ): array {
        return [
            'presences' => [
                $inscription->id => [
                    'etat' => $etat,
                    'observation' => $observation,
                ],
            ],
        ];
    }

    public function test_seul_admin_accede_aux_presences(): void
    {
        $this->get('/admin/presences')
            ->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin/presences')
            ->assertForbidden();

        $this->actingAs(User::factory()->formateur()->create())
            ->get('/admin/presences')
            ->assertForbidden();
    }

    public function test_la_liste_des_presences_s_affiche(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);

        $this->actingAs($this->admin)
            ->get('/admin/presences')
            ->assertOk()
            ->assertSee($groupe->nom)
            ->assertViewHas('seances', function ($seances) use ($seance) {
                return $seances->total() === 1
                    && $seances->first()->id === $seance->id;
            });
    }

    public function test_la_page_detail_affiche_les_inscriptions_confirmees(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);

        $inscription = $this->creerInscription($groupe);

        $this->creerInscription($groupe, 'annulee');

        $this->actingAs($this->admin)
            ->get("/admin/presences/{$seance->id}")
            ->assertOk()
            ->assertViewHas('inscriptions', function ($inscriptions) use ($inscription) {
                return $inscriptions->count() === 1
                    && $inscriptions->first()->id === $inscription->id;
            });
    }

    public function test_admin_peut_enregistrer_une_presence(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe);

        $this->actingAs($this->admin)
            ->post(
                "/admin/presences/{$seance->id}",
                $this->donneesPresence($inscription, 'present', 'Présent au cours')
            )
            ->assertRedirect("/admin/presences/{$seance->id}")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('presences', [
            'inscription_id' => $inscription->id,
            'seance_id' => $seance->id,
            'etat' => 'present',
            'observation' => 'Présent au cours',
        ]);
    }

    public function test_une_presence_existante_est_mise_a_jour_sans_doublon(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe);

        $presence = Presence::create([
            'inscription_id' => $inscription->id,
            'seance_id' => $seance->id,
            'etat' => 'absent',
            'observation' => null,
        ]);

        $this->actingAs($this->admin)
            ->post(
                "/admin/presences/{$seance->id}",
                $this->donneesPresence($inscription, 'retard', 'Arrivée tardive')
            )
            ->assertRedirect();

        $this->assertDatabaseCount('presences', 1);

        $this->assertDatabaseHas('presences', [
            'id' => $presence->id,
            'etat' => 'retard',
            'observation' => 'Arrivée tardive',
        ]);
    }

    public function test_les_quatre_etats_de_presence_sont_acceptes(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);

        foreach (Presence::ETATS as $etat) {
            $inscription = $this->creerInscription($groupe);

            $this->actingAs($this->admin)
                ->post(
                    "/admin/presences/{$seance->id}",
                    $this->donneesPresence($inscription, $etat)
                )
                ->assertRedirect();
        }

        $this->assertDatabaseCount('presences', 4);
    }

    public function test_un_etat_invalide_est_refuse(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe);

        $this->actingAs($this->admin)
            ->post(
                "/admin/presences/{$seance->id}",
                $this->donneesPresence($inscription, 'inconnu')
            )
            ->assertSessionHasErrors('presences.' . $inscription->id . '.etat');

        $this->assertDatabaseCount('presences', 0);
    }

    public function test_les_donnees_de_presence_sont_obligatoires(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);

        $this->actingAs($this->admin)
            ->post("/admin/presences/{$seance->id}", [])
            ->assertSessionHasErrors('presences');

        $this->assertDatabaseCount('presences', 0);
    }

    public function test_une_inscription_non_confirmee_ne_peut_pas_etre_enregistree(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe, 'annulee');

        $this->actingAs($this->admin)
            ->post(
                "/admin/presences/{$seance->id}",
                $this->donneesPresence($inscription)
            )
            ->assertForbidden();

        $this->assertDatabaseCount('presences', 0);
    }

    public function test_une_inscription_d_un_autre_groupe_est_refusee(): void
    {
        $groupe1 = $this->creerGroupe();
        $groupe2 = $this->creerGroupe();

        $seance = $this->creerSeance($groupe1);
        $inscription = $this->creerInscription($groupe2);

        $this->actingAs($this->admin)
            ->post(
                "/admin/presences/{$seance->id}",
                $this->donneesPresence($inscription)
            )
            ->assertForbidden();

        $this->assertDatabaseCount('presences', 0);
    }

    public function test_une_observation_trop_longue_est_refusee(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe);

        $this->actingAs($this->admin)
            ->post(
                "/admin/presences/{$seance->id}",
                $this->donneesPresence($inscription, 'present', str_repeat('A', 1001))
            )
            ->assertSessionHasErrors(
                'presences.' . $inscription->id . '.observation'
            );

        $this->assertDatabaseCount('presences', 0);
    }

    public function test_une_observation_non_textuelle_est_refusee(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe);

        $this->actingAs($this->admin)
            ->post("/admin/presences/{$seance->id}", [
                'presences' => [
                    $inscription->id => [
                        'etat' => 'present',
                        'observation' => ['valeur'],
                    ],
                ],
            ])
            ->assertSessionHasErrors(
                'presences.' . $inscription->id . '.observation'
            );

        $this->assertDatabaseCount('presences', 0);
    }

    public function test_la_recherche_des_presences_fonctionne(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe);

        Presence::create([
            'inscription_id' => $inscription->id,
            'seance_id' => $seance->id,
            'etat' => 'present',
        ]);

        $etudiant = $inscription->etudiant;

        $this->actingAs($this->admin)
            ->get('/admin/presences?recherche=' . urlencode($etudiant->nom))
            ->assertOk()
            ->assertViewHas('presences', function ($presences) {
                return $presences->total() === 1;
            });
    }

    public function test_la_page_detail_affiche_les_presences_existantes(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe);

        Presence::create([
            'inscription_id' => $inscription->id,
            'seance_id' => $seance->id,
            'etat' => 'present',
            'observation' => 'Présent',
        ]);

        $this->actingAs($this->admin)
            ->get("/admin/presences/{$seance->id}")
            ->assertOk()
            ->assertViewHas('presences', function ($presences) use ($inscription) {
                return $presences->has($inscription->id);
            });
    }

    public function test_une_seance_inexistante_retourne_404(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/presences/999999')
            ->assertNotFound();
    }

    public function test_une_inscription_non_autorisee_n_est_pas_enregistree(): void
    {
        $groupe = $this->creerGroupe();
        $seance = $this->creerSeance($groupe);
        $inscription = $this->creerInscription($groupe);

        $this->actingAs($this->admin)
            ->post("/admin/presences/{$seance->id}", [
                'presences' => [
                    $inscription->id => [
                        'etat' => 'present',
                    ],
                    999999 => [
                        'etat' => 'absent',
                    ],
                ],
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('presences', 0);
    }
}
