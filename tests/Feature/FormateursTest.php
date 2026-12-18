<?php

namespace Tests\Feature;

use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class FormateursTest extends TestCase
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
            'nom' => 'Benali',
            'prenom' => 'Ahmed',
            'email' => 'ahmed.benali@centre.ma',
            'telephone' => '0612345601',
            'specialite' => 'Développement web',
            'diplome' => 'Master informatique',
            'experience' => 8,
            'tarif_horaire' => '250.50',
            'statut' => 'actif',
            'password' => 'motdepasse1',
            'password_confirmation' => 'motdepasse1',
        ], $surcharge);
    }

    private function donneesModification(Formateur $formateur, array $surcharge = []): array
    {
        $donnees = $this->donneesValides(['email' => $formateur->user->email]);
        unset($donnees['password'], $donnees['password_confirmation']);

        return array_merge($donnees, $surcharge);
    }

    public function test_seul_l_admin_gere_les_formateurs(): void
    {
        $this->get('/admin/formateurs')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/formateurs')->assertForbidden();
        $this->actingAs(User::factory()->formateur()->create())
            ->post('/admin/formateurs', $this->donneesValides())->assertForbidden();
    }

    public function test_creation_du_compte_et_de_la_fiche_ensemble(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formateurs', $this->donneesValides([
                'photo' => UploadedFile::fake()->create('photo.jpg', 500, 'image/jpeg'),
            ]))
            ->assertRedirect('/admin/formateurs')
            ->assertSessionHas('success');

        $formateur = Formateur::firstOrFail();
        $this->assertSame('formateur', $formateur->user->role);
        $this->assertSame('ahmed.benali@centre.ma', $formateur->user->email);
        $this->assertSame('Ahmed Benali', $formateur->user->name);
        $this->assertTrue(Hash::check('motdepasse1', $formateur->user->password));
        $this->assertSame('250.50', $formateur->tarif_horaire);
        $this->assertSame(8, $formateur->experience);
        Storage::disk('public')->assertExists($formateur->photo);
    }

    public function test_si_la_fiche_echoue_le_compte_n_est_pas_cree(): void
    {
        Formateur::creating(function () {
            throw new RuntimeException('Échec simulé');
        });

        try {
            $this->withoutExceptionHandling()
                ->actingAs($this->admin)
                ->post('/admin/formateurs', $this->donneesValides());
        } catch (RuntimeException) {
        }

        $this->assertDatabaseMissing('users', ['email' => 'ahmed.benali@centre.ma']);
        $this->assertSame(0, Formateur::count());
    }

    public function test_champs_obligatoires_avec_messages_francais(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formateurs', [])
            ->assertSessionHasErrors([
                'nom', 'prenom', 'email', 'telephone', 'specialite',
                'experience', 'tarif_horaire', 'statut', 'password',
            ])
            ->assertSessionHasErrors(['specialite' => 'Le champ spécialité est obligatoire.'])
            ->assertSessionDoesntHaveErrors(['diplome', 'photo']);
    }

    public function test_l_email_est_unique(): void
    {
        $existant = Formateur::factory()->create();

        $this->actingAs($this->admin)
            ->post('/admin/formateurs', $this->donneesValides(['email' => $existant->user->email]))
            ->assertSessionHasErrors('email');
    }

    public function test_tarif_et_experience_controles(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formateurs', $this->donneesValides(['tarif_horaire' => '-10', 'experience' => 'beaucoup']))
            ->assertSessionHasErrors(['tarif_horaire', 'experience']);

        $this->actingAs($this->admin)
            ->post('/admin/formateurs', $this->donneesValides(['tarif_horaire' => '12.345']))
            ->assertSessionHasErrors('tarif_horaire');
    }

    public function test_le_tarif_accepte_la_virgule(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formateurs', $this->donneesValides(['tarif_horaire' => '180,75']))
            ->assertSessionHasNoErrors();

        $this->assertSame('180.75', Formateur::firstOrFail()->tarif_horaire);
    }

    public function test_photo_type_et_taille_controles(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/formateurs', $this->donneesValides([
                'photo' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('photo');

        $this->actingAs($this->admin)
            ->post('/admin/formateurs', $this->donneesValides([
                'photo' => UploadedFile::fake()->create('grande.jpg', 3000, 'image/jpeg'),
            ]))
            ->assertSessionHasErrors(['photo' => 'La photo ne doit pas dépasser 2 Mo.']);
    }

    public function test_liste_recherche_et_filtre_statut(): void
    {
        Formateur::factory()->create(['nom' => 'Tazi', 'specialite' => 'Réseaux']);
        Formateur::factory()->create(['nom' => 'Idrissi', 'specialite' => 'Anglais', 'statut' => 'inactif']);

        $this->actingAs($this->admin)->get('/admin/formateurs')
            ->assertOk()->assertSee('Tazi')->assertSee('Idrissi');

        $this->actingAs($this->admin)->get('/admin/formateurs?recherche=tazi')
            ->assertSee('Tazi')->assertDontSee('Idrissi');

        $this->actingAs($this->admin)->get('/admin/formateurs?recherche=anglais')
            ->assertSee('Idrissi')->assertDontSee('Tazi');

        $this->actingAs($this->admin)->get('/admin/formateurs?statut=inactif')
            ->assertSee('Idrissi')->assertDontSee('Tazi');
    }

    public function test_la_liste_est_paginee(): void
    {
        Formateur::factory()->count(12)->create();

        $this->actingAs($this->admin)->get('/admin/formateurs')
            ->assertViewHas('formateurs', fn ($f) => $f->count() === 10 && $f->total() === 12);
    }

    public function test_modification_de_la_fiche_et_de_l_email(): void
    {
        $formateur = Formateur::factory()->create();

        $this->actingAs($this->admin)
            ->put("/admin/formateurs/{$formateur->id}", $this->donneesModification($formateur, [
                'email' => 'nouveau@centre.ma',
                'specialite' => 'Cybersécurité',
            ]))
            ->assertRedirect("/admin/formateurs/{$formateur->id}")
            ->assertSessionHasNoErrors();

        $formateur->refresh();
        $this->assertSame('Cybersécurité', $formateur->specialite);
        $this->assertSame('nouveau@centre.ma', $formateur->user->email);
        $this->assertSame('Ahmed Benali', $formateur->user->name);
    }

    public function test_le_mot_de_passe_ne_se_modifie_pas_depuis_la_fiche(): void
    {
        $formateur = Formateur::factory()->create();

        $this->actingAs($this->admin)
            ->put("/admin/formateurs/{$formateur->id}", $this->donneesModification($formateur, [
                'password' => 'piratage1', 'password_confirmation' => 'piratage1',
            ]))
            ->assertSessionHasErrors('password');
    }

    public function test_remplacer_la_photo_supprime_l_ancienne(): void
    {
        $ancienne = UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')->store('formateurs', 'public');
        $formateur = Formateur::factory()->create(['photo' => $ancienne]);

        $this->actingAs($this->admin)->put("/admin/formateurs/{$formateur->id}", $this->donneesModification($formateur, [
            'photo' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg'),
        ]));

        Storage::disk('public')->assertMissing($ancienne);
        Storage::disk('public')->assertExists($formateur->fresh()->photo);
    }

    public function test_supprimer_un_formateur_sans_groupe_supprime_aussi_le_compte(): void
    {
        $formateur = Formateur::factory()->create();
        $userId = $formateur->user_id;

        $this->actingAs($this->admin)->delete("/admin/formateurs/{$formateur->id}")
            ->assertRedirect('/admin/formateurs')->assertSessionHas('success');

        $this->assertModelMissing($formateur);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_un_formateur_avec_groupes_est_archive_et_non_supprime(): void
    {
        if (! class_exists(Groupe::class)) {
            $this->markTestSkipped('Nécessite le modèle Groupe (Membre B — B1).');
        }

        $formateur = Formateur::factory()->create(['statut' => 'actif']);
        Groupe::factory()->create(['formateur_id' => $formateur->id]);

        $this->actingAs($this->admin)->delete("/admin/formateurs/{$formateur->id}")
            ->assertRedirect('/admin/formateurs');

        $this->assertModelExists($formateur);
        $this->assertSame('archive', $formateur->fresh()->statut);
    }

    public function test_pages_creation_detail_et_modification(): void
    {
        $formateur = Formateur::factory()->create(['nom' => 'Tazi', 'prenom' => 'Mohamed']);

        $this->actingAs($this->admin)->get('/admin/formateurs/create')->assertOk();

        $this->actingAs($this->admin)->get("/admin/formateurs/{$formateur->id}")
            ->assertOk()->assertSee('Mohamed Tazi')->assertSee($formateur->user->email)
            ->assertSee('Groupes attribués');

        $this->actingAs($this->admin)->get("/admin/formateurs/{$formateur->id}/edit")
            ->assertOk()->assertSee($formateur->specialite);
    }
}
