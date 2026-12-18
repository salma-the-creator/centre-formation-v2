<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EtudiantsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        Storage::fake('public');
    }

    private function donneesValides(array $surcharge = []): array
    {
        return array_merge([
            'matricule' => 'ET050',
            'nom' => 'Alaoui',
            'prenom' => 'Yassine',
            'date_naissance' => '2003-02-10',
            'email' => 'yassine@centre.ma',
            'telephone' => '0661 22 33 44',
            'date_inscription' => '2026-09-01',
            'statut' => 'actif',
            'password' => 'motdepasse1',
            'password_confirmation' => 'motdepasse1',
        ], $surcharge);
    }

    /**
     * Une inscription exige un groupe : GroupeFactory du Membre B si elle existe,
     * sinon une table minimale le temps que la migration groupes soit fusionnée.
     */
    private function creerInscription(Etudiant $etudiant): void
    {
        if (class_exists(Groupe::class)) {
            $groupeId = Groupe::factory()->create()->id;
        } else {
            if (! Schema::hasTable('groupes')) {
                Schema::create('groupes', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('formation_id');
                });
            }
            $groupeId = DB::table('groupes')->insertGetId(['formation_id' => Formation::factory()->create()->id]);
        }

        DB::table('inscriptions')->insert([
            'etudiant_id' => $etudiant->id,
            'groupe_id' => $groupeId,
            'date_inscription' => now()->toDateString(),
            'montant_convenu' => 2500,
            'statut' => 'confirmee',
        ]);
    }

    public function test_seul_l_admin_gere_les_etudiants(): void
    {
        $this->get('/admin/etudiants')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/etudiants')->assertForbidden();
        $this->actingAs(User::factory()->formateur()->create())
            ->post('/admin/etudiants', $this->donneesValides())->assertForbidden();
    }

    public function test_creation_du_compte_et_de_la_fiche_ensemble(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/etudiants', $this->donneesValides([
                'sexe' => 'M',
                'cin' => 'bk445566',
                'adresse' => 'Rabat',
                'photo' => UploadedFile::fake()->create('photo.jpg', 500, 'image/jpeg'),
            ]))
            ->assertRedirect('/admin/etudiants')
            ->assertSessionHas('success');

        $etudiant = Etudiant::where('matricule', 'ET050')->firstOrFail();
        $this->assertSame('etudiant', $etudiant->user->role);
        $this->assertSame('yassine@centre.ma', $etudiant->user->email);
        $this->assertSame('Yassine Alaoui', $etudiant->user->name);
        $this->assertTrue(Hash::check('motdepasse1', $etudiant->user->password));
        $this->assertSame('BK445566', $etudiant->cin);
        $this->assertSame('0661 22 33 44', $etudiant->telephone);
        Storage::disk('public')->assertExists($etudiant->photo);
    }

    public function test_si_la_fiche_echoue_le_compte_n_est_pas_cree(): void
    {
        // On simule une erreur pendant l'enregistrement de la fiche :
        // la transaction doit annuler aussi la création du compte.
        Etudiant::creating(function () {
            throw new \RuntimeException('Échec simulé');
        });

        try {
            $this->withoutExceptionHandling()
                ->actingAs($this->admin)
                ->post('/admin/etudiants', $this->donneesValides());
        } catch (\RuntimeException) {
        }

        $this->assertDatabaseMissing('users', ['email' => 'yassine@centre.ma']);
        $this->assertSame(0, Etudiant::count());
    }

    public function test_champs_obligatoires_avec_messages_francais(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/etudiants', [])
            ->assertSessionHasErrors([
                'matricule', 'nom', 'prenom', 'date_naissance', 'email',
                'telephone', 'date_inscription', 'statut', 'password',
            ])
            ->assertSessionHasErrors(['nom' => 'Le champ nom est obligatoire.']);
    }

    public function test_matricule_email_et_cin_uniques(): void
    {
        $existant = Etudiant::factory()->create(['matricule' => 'ET001', 'cin' => 'AB123']);

        $this->actingAs($this->admin)
            ->post('/admin/etudiants', $this->donneesValides([
                'matricule' => 'ET001',
                'email' => $existant->user->email,
                'cin' => 'ab123', // même CIN en minuscules
            ]))
            ->assertSessionHasErrors(['matricule', 'email', 'cin']);
    }

    public function test_la_cin_vide_est_autorisee_plusieurs_fois(): void
    {
        Etudiant::factory()->create(['cin' => null]);

        $this->actingAs($this->admin)
            ->post('/admin/etudiants', $this->donneesValides(['cin' => '']))
            ->assertSessionHasNoErrors();

        $this->assertNull(Etudiant::where('matricule', 'ET050')->value('cin'));
    }

    public function test_photo_type_et_taille_controles(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/etudiants', $this->donneesValides([
                'photo' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('photo');

        $this->actingAs($this->admin)
            ->post('/admin/etudiants', $this->donneesValides([
                'photo' => UploadedFile::fake()->create('grande.jpg', 3000, 'image/jpeg'),
            ]))
            ->assertSessionHasErrors(['photo' => 'La photo ne doit pas dépasser 2 Mo.']);
    }

    public function test_date_de_naissance_dans_le_passe(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/etudiants', $this->donneesValides(['date_naissance' => now()->addDay()->toDateString()]))
            ->assertSessionHasErrors('date_naissance');
    }

    public function test_liste_recherche_par_nom_ou_matricule_et_filtre_statut(): void
    {
        Etudiant::factory()->create(['nom' => 'Alami', 'prenom' => 'Sara', 'matricule' => 'ET001']);
        Etudiant::factory()->create(['nom' => 'Bennani', 'prenom' => 'Omar', 'matricule' => 'ET002', 'statut' => 'archive']);

        $this->actingAs($this->admin)->get('/admin/etudiants')
            ->assertOk()->assertSee('Alami')->assertSee('Bennani');

        $this->actingAs($this->admin)->get('/admin/etudiants?recherche=alami')
            ->assertSee('Alami')->assertDontSee('Bennani');

        $this->actingAs($this->admin)->get('/admin/etudiants?recherche=ET002')
            ->assertSee('Bennani')->assertDontSee('Alami');

        $this->actingAs($this->admin)->get('/admin/etudiants?statut=archive')
            ->assertSee('Bennani')->assertDontSee('Alami');
    }

    public function test_filtre_par_formation(): void
    {
        if (! class_exists(Groupe::class)) {
            $this->markTestSkipped('Nécessite le modèle Groupe (Membre B — B1).');
        }

        $suivi = Etudiant::factory()->create(['nom' => 'Inscrit']);
        Etudiant::factory()->create(['nom' => 'Libre']);
        $this->creerInscription($suivi);
        $formationId = DB::table('groupes')->value('formation_id');

        $this->actingAs($this->admin)->get("/admin/etudiants?formation={$formationId}")
            ->assertSee('Inscrit')->assertDontSee('Libre');
    }

    public function test_la_liste_est_paginee(): void
    {
        Etudiant::factory()->count(13)->create();

        $this->actingAs($this->admin)->get('/admin/etudiants')
            ->assertViewHas('etudiants', fn ($e) => $e->count() === 10 && $e->total() === 13);
    }

    public function test_modification_de_la_fiche_et_de_l_email(): void
    {
        $etudiant = Etudiant::factory()->create(['photo' => null]);
        $donnees = $this->donneesValides([
            'matricule' => $etudiant->matricule, // garder son matricule : autorisé
            'email' => 'nouveau@centre.ma',
            'photo' => UploadedFile::fake()->create('p.png', 100, 'image/png'),
        ]);
        unset($donnees['password'], $donnees['password_confirmation']);

        $this->actingAs($this->admin)->put("/admin/etudiants/{$etudiant->id}", $donnees)
            ->assertRedirect("/admin/etudiants/{$etudiant->id}")
            ->assertSessionHasNoErrors();

        $etudiant->refresh();
        $this->assertSame('Alaoui', $etudiant->nom);
        $this->assertSame('nouveau@centre.ma', $etudiant->user->email);
        Storage::disk('public')->assertExists($etudiant->photo);
    }

    public function test_remplacer_la_photo_supprime_l_ancienne(): void
    {
        $ancienne = UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')->store('etudiants', 'public');
        $etudiant = Etudiant::factory()->create(['photo' => $ancienne]);
        $donnees = $this->donneesValides([
            'matricule' => $etudiant->matricule,
            'email' => $etudiant->user->email,
            'photo' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg'),
        ]);
        unset($donnees['password'], $donnees['password_confirmation']);

        $this->actingAs($this->admin)->put("/admin/etudiants/{$etudiant->id}", $donnees);

        Storage::disk('public')->assertMissing($ancienne);
        Storage::disk('public')->assertExists($etudiant->fresh()->photo);
    }

    public function test_supprimer_un_etudiant_sans_inscription_supprime_aussi_le_compte(): void
    {
        $etudiant = Etudiant::factory()->create();
        $userId = $etudiant->user_id;

        $this->actingAs($this->admin)->delete("/admin/etudiants/{$etudiant->id}")
            ->assertRedirect('/admin/etudiants')->assertSessionHas('success');

        $this->assertModelMissing($etudiant);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_un_etudiant_avec_inscription_est_archive_et_non_supprime(): void
    {
        $etudiant = Etudiant::factory()->create(['statut' => 'actif']);
        $this->creerInscription($etudiant);

        $this->actingAs($this->admin)->delete("/admin/etudiants/{$etudiant->id}")
            ->assertRedirect('/admin/etudiants');

        $this->assertModelExists($etudiant);
        $this->assertSame('archive', $etudiant->fresh()->statut);
    }

    public function test_le_formulaire_propose_le_prochain_matricule(): void
    {
        Etudiant::factory()->create(['matricule' => 'ET007']);

        $this->actingAs($this->admin)->get('/admin/etudiants/create')
            ->assertOk()->assertSee('value="ET008"', false);
    }

    public function test_pages_detail_et_modification(): void
    {
        $etudiant = Etudiant::factory()->create(['nom' => 'Alami', 'prenom' => 'Sara']);

        $this->actingAs($this->admin)->get("/admin/etudiants/{$etudiant->id}")
            ->assertOk()->assertSee('Sara Alami')->assertSee($etudiant->user->email);

        $this->actingAs($this->admin)->get("/admin/etudiants/{$etudiant->id}/edit")
            ->assertOk()->assertSee($etudiant->matricule);
    }
}
