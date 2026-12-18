<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormationsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Categorie $categorie;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->categorie = Categorie::factory()->create(['nom' => 'Informatique']);
        Storage::fake('public');
    }

    private function donneesValides(array $surcharge = []): array
    {
        return array_merge([
            'code' => 'F010',
            'intitule' => 'Python pour débutants',
            'description' => 'Bases de la programmation.',
            'categorie_id' => $this->categorie->id,
            'duree' => 60,
            'prix' => '1800.00',
            'niveau' => 'debutant',
            'disponible' => '1',
            'archivee' => '0',
        ], $surcharge);
    }

    public function test_seul_l_admin_gere_les_formations(): void
    {
        $this->get('/admin/formations')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/formations')->assertForbidden();
        $this->actingAs(User::factory()->formateur()->create())
            ->post('/admin/formations', $this->donneesValides())->assertForbidden();

        $this->assertSame(0, Formation::count());
    }

    public function test_creer_une_formation_avec_image(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formations', $this->donneesValides([
                'code' => 'f010', // mis en majuscules
                'image' => UploadedFile::fake()->create('python.jpg', 300, 'image/jpeg'),
            ]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $formation = Formation::firstOrFail();
        $this->assertSame('F010', $formation->code);
        $this->assertSame('1800.00', $formation->prix);
        $this->assertTrue($formation->disponible);
        $this->assertFalse($formation->archivee);
        $this->assertTrue($formation->categorie->is($this->categorie));
        Storage::disk('public')->assertExists($formation->image);
    }

    public function test_case_disponible_non_cochee_enregistre_false(): void
    {
        $donnees = $this->donneesValides();
        unset($donnees['disponible']); // case non cochée : le navigateur n'envoie rien

        $this->actingAs($this->admin)->post('/admin/formations', $donnees)->assertSessionHasNoErrors();

        $this->assertFalse(Formation::firstOrFail()->disponible);
    }

    public function test_champs_obligatoires_avec_messages_francais(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formations', [])
            ->assertSessionHasErrors(['code', 'intitule', 'categorie_id', 'duree', 'prix', 'niveau'])
            ->assertSessionHasErrors(['intitule' => 'Le champ intitulé est obligatoire.'])
            ->assertSessionDoesntHaveErrors(['description', 'image']);
    }

    public function test_le_code_est_unique(): void
    {
        Formation::factory()->create(['code' => 'F010']);

        $this->actingAs($this->admin)
            ->post('/admin/formations', $this->donneesValides(['code' => 'f010']))
            ->assertSessionHasErrors('code');
    }

    public function test_categorie_prix_duree_et_niveau_controles(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formations', $this->donneesValides([
                'categorie_id' => 999,
                'prix' => '-5',
                'duree' => '0',
                'niveau' => 'expert',
            ]))
            ->assertSessionHasErrors(['categorie_id', 'prix', 'duree', 'niveau'])
            ->assertSessionHasErrors(['categorie_id' => 'La catégorie choisie n\'existe pas.']);
    }

    public function test_le_prix_accepte_la_virgule(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formations', $this->donneesValides(['prix' => '2 500,50']))
            ->assertSessionHasNoErrors();

        $this->assertSame('2500.50', Formation::firstOrFail()->prix);
    }

    public function test_image_type_et_taille_controles(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formations', $this->donneesValides([
                'image' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('image');

        $this->actingAs($this->admin)
            ->post('/admin/formations', $this->donneesValides([
                'image' => UploadedFile::fake()->create('grande.jpg', 3000, 'image/jpeg'),
            ]))
            ->assertSessionHasErrors(['image' => 'L\'image ne doit pas dépasser 2 Mo.']);
    }

    public function test_liste_recherche_et_filtre_par_categorie(): void
    {
        $langues = Categorie::factory()->create(['nom' => 'Langues']);
        Formation::factory()->create(['code' => 'F001', 'intitule' => 'Laravel', 'categorie_id' => $this->categorie->id]);
        Formation::factory()->create(['code' => 'F002', 'intitule' => 'Anglais', 'categorie_id' => $langues->id]);

        $this->actingAs($this->admin)->get('/admin/formations')
            ->assertOk()->assertSee('Laravel')->assertSee('Anglais');

        $this->actingAs($this->admin)->get('/admin/formations?recherche=laravel')
            ->assertSee('Laravel')->assertDontSee('Anglais');

        $this->actingAs($this->admin)->get('/admin/formations?recherche=F002')
            ->assertSee('Anglais')->assertDontSee('Laravel');

        $this->actingAs($this->admin)->get("/admin/formations?categorie={$langues->id}")
            ->assertSee('Anglais')->assertDontSee('Laravel');
    }

    public function test_filtre_par_etat(): void
    {
        Formation::factory()->create(['intitule' => 'Ouverte', 'disponible' => true, 'archivee' => false]);
        Formation::factory()->create(['intitule' => 'Fermee', 'disponible' => false, 'archivee' => false]);
        Formation::factory()->create(['intitule' => 'Ancienne', 'disponible' => false, 'archivee' => true]);

        $this->actingAs($this->admin)->get('/admin/formations?etat=disponible')
            ->assertSee('Ouverte')->assertDontSee('Fermee')->assertDontSee('Ancienne');

        $this->actingAs($this->admin)->get('/admin/formations?etat=indisponible')
            ->assertSee('Fermee')->assertDontSee('Ouverte')->assertDontSee('Ancienne');

        $this->actingAs($this->admin)->get('/admin/formations?etat=archivee')
            ->assertSee('Ancienne')->assertDontSee('Ouverte')->assertDontSee('Fermee');
    }

    public function test_la_liste_est_paginee(): void
    {
        Formation::factory()->count(12)->create(['categorie_id' => $this->categorie->id]);

        $this->actingAs($this->admin)->get('/admin/formations')
            ->assertViewHas('formations', fn ($f) => $f->count() === 10 && $f->total() === 12);
    }

    public function test_modifier_une_formation_en_gardant_son_code(): void
    {
        $formation = Formation::factory()->create(['code' => 'F010']);

        $this->actingAs($this->admin)
            ->put("/admin/formations/{$formation->id}", $this->donneesValides(['intitule' => 'Python avancé']))
            ->assertRedirect("/admin/formations/{$formation->id}")
            ->assertSessionHasNoErrors();

        $this->assertSame('Python avancé', $formation->fresh()->intitule);
    }

    public function test_remplacer_l_image_supprime_l_ancienne(): void
    {
        $ancienne = UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')->store('formations', 'public');
        $formation = Formation::factory()->create(['code' => 'F010', 'image' => $ancienne]);

        $this->actingAs($this->admin)->put("/admin/formations/{$formation->id}", $this->donneesValides([
            'image' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg'),
        ]));

        Storage::disk('public')->assertMissing($ancienne);
        Storage::disk('public')->assertExists($formation->fresh()->image);
    }

    public function test_modifier_sans_nouvelle_image_garde_l_ancienne(): void
    {
        $image = UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')->store('formations', 'public');
        $formation = Formation::factory()->create(['code' => 'F010', 'image' => $image]);

        $this->actingAs($this->admin)->put("/admin/formations/{$formation->id}", $this->donneesValides());

        $this->assertSame($image, $formation->fresh()->image);
        Storage::disk('public')->assertExists($image);
    }

    public function test_supprimer_une_formation_sans_historique(): void
    {
        $image = UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')->store('formations', 'public');
        $formation = Formation::factory()->create(['image' => $image]);

        $this->actingAs($this->admin)->delete("/admin/formations/{$formation->id}")
            ->assertRedirect('/admin/formations')->assertSessionHas('success');

        $this->assertModelMissing($formation);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_une_formation_avec_groupes_est_archivee_et_non_supprimee(): void
    {
        if (! class_exists(Groupe::class)) {
            $this->markTestSkipped('Nécessite le modèle Groupe (Membre B — B1).');
        }

        $formation = Formation::factory()->create(['disponible' => true]);
        Groupe::factory()->create(['formation_id' => $formation->id]);

        $this->actingAs($this->admin)->delete("/admin/formations/{$formation->id}")
            ->assertRedirect('/admin/formations');

        $formation->refresh();
        $this->assertModelExists($formation);
        $this->assertTrue($formation->archivee);
        $this->assertFalse($formation->disponible);
    }

    public function test_une_formation_archivee_sort_du_catalogue(): void
    {
        Formation::factory()->create(['intitule' => 'Visible', 'disponible' => true, 'archivee' => false]);
        Formation::factory()->create(['intitule' => 'Archivee', 'disponible' => true, 'archivee' => true]);
        Formation::factory()->create(['intitule' => 'Fermee', 'disponible' => false, 'archivee' => false]);

        $this->assertSame(['Visible'], Formation::catalogue()->pluck('intitule')->all());
    }

    public function test_le_formulaire_propose_le_prochain_code(): void
    {
        Formation::factory()->create(['code' => 'F005']);

        $this->actingAs($this->admin)->get('/admin/formations/create')
            ->assertOk()->assertSee('value="F006"', false);
    }

    public function test_pages_detail_et_modification(): void
    {
        $formation = Formation::factory()->create([
            'intitule' => 'Réseaux',
            'categorie_id' => $this->categorie->id,
            'niveau' => 'intermediaire',
        ]);

        $this->actingAs($this->admin)->get("/admin/formations/{$formation->id}")
            ->assertOk()->assertSee('Réseaux')->assertSee('Informatique')
            ->assertSee('Intermédiaire')->assertSee('Groupes associés');

        $this->actingAs($this->admin)->get("/admin/formations/{$formation->id}/edit")
            ->assertOk()->assertSee($formation->code);
    }
}
