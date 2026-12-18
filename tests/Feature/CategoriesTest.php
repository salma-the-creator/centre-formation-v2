<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Formation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_seul_l_admin_gere_les_categories(): void
    {
        $this->get('/admin/categories')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/categories')->assertForbidden();
        $this->actingAs(User::factory()->formateur()->create())
            ->post('/admin/categories', ['nom' => 'Pirate'])->assertForbidden();

        $this->assertDatabaseMissing('categories', ['nom' => 'Pirate']);
    }

    public function test_liste_avec_nombre_de_formations_et_recherche(): void
    {
        $info = Categorie::factory()->create(['nom' => 'Informatique']);
        Categorie::factory()->create(['nom' => 'Langues']);
        Formation::factory()->count(2)->create(['categorie_id' => $info->id]);

        $this->actingAs($this->admin)->get('/admin/categories')
            ->assertOk()->assertSee('Informatique')->assertSee('Langues');

        $this->actingAs($this->admin)->get('/admin/categories?recherche=info')
            ->assertSee('Informatique')->assertDontSee('Langues')
            ->assertViewHas('categories', fn ($c) => $c->first()->formations_count === 2);
    }

    public function test_la_liste_est_paginee_et_garde_la_recherche(): void
    {
        Categorie::factory()->count(12)->sequence(fn ($s) => ['nom' => 'Cat '.$s->index])->create();

        $this->actingAs($this->admin)->get('/admin/categories?recherche=Cat')
            ->assertViewHas('categories', fn ($c) => $c->count() === 10 && $c->total() === 12)
            ->assertSee('recherche=Cat&amp;page=2', false);
    }

    public function test_creer_une_categorie(): void
    {
        $this->actingAs($this->admin)->post('/admin/categories', [
            'nom' => 'Marketing',
            'description' => 'Marketing digital',
        ])->assertRedirect('/admin/categories')->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['nom' => 'Marketing', 'description' => 'Marketing digital']);
    }

    public function test_le_nom_est_obligatoire_avec_message_francais_et_old(): void
    {
        $this->actingAs($this->admin)
            ->from('/admin/categories/create')
            ->post('/admin/categories', ['nom' => '', 'description' => 'Texte gardé'])
            ->assertRedirect('/admin/categories/create')
            ->assertSessionHasErrors(['nom' => 'Le champ nom est obligatoire.'])
            ->assertSessionHasInput('description', 'Texte gardé');

        $this->assertSame(0, Categorie::count());
    }

    public function test_le_nom_est_unique(): void
    {
        Categorie::factory()->create(['nom' => 'Gestion']);

        $this->actingAs($this->admin)->post('/admin/categories', ['nom' => 'Gestion'])
            ->assertSessionHasErrors('nom');
    }

    public function test_modifier_une_categorie_en_gardant_son_nom(): void
    {
        $categorie = Categorie::factory()->create(['nom' => 'Langues']);

        $this->actingAs($this->admin)->put("/admin/categories/{$categorie->id}", [
            'nom' => 'Langues',
            'description' => 'Nouvelle description',
        ])->assertRedirect('/admin/categories')->assertSessionHasNoErrors();

        $this->assertSame('Nouvelle description', $categorie->fresh()->description);
    }

    public function test_modifier_vers_un_nom_deja_pris_est_refuse(): void
    {
        Categorie::factory()->create(['nom' => 'Gestion']);
        $categorie = Categorie::factory()->create(['nom' => 'Langues']);

        $this->actingAs($this->admin)->put("/admin/categories/{$categorie->id}", ['nom' => 'Gestion'])
            ->assertSessionHasErrors('nom');

        $this->assertSame('Langues', $categorie->fresh()->nom);
    }

    public function test_supprimer_une_categorie_vide(): void
    {
        $categorie = Categorie::factory()->create();

        $this->actingAs($this->admin)->delete("/admin/categories/{$categorie->id}")
            ->assertRedirect('/admin/categories')->assertSessionHas('success');

        $this->assertModelMissing($categorie);
    }

    public function test_une_categorie_avec_formations_n_est_pas_supprimee(): void
    {
        $categorie = Categorie::factory()->create();
        Formation::factory()->create(['categorie_id' => $categorie->id]);

        $this->actingAs($this->admin)->delete("/admin/categories/{$categorie->id}")
            ->assertRedirect('/admin/categories')->assertSessionHas('error');

        $this->assertModelExists($categorie);
    }

    public function test_les_pages_s_affichent(): void
    {
        $categorie = Categorie::factory()->create(['nom' => "Langues d'Asie"]);
        Formation::factory()->create(['categorie_id' => $categorie->id, 'intitule' => 'Japonais débutant']);

        $this->actingAs($this->admin)->get('/admin/categories/create')->assertOk();
        $this->actingAs($this->admin)->get("/admin/categories/{$categorie->id}/edit")
            ->assertOk()->assertSee("Langues d'Asie"); // assertSee échappe comme Blade
        $this->actingAs($this->admin)->get('/admin/categories')
            ->assertOk()->assertDontSee("confirm('Supprimer la catégorie « Langues d'Asie", false);
        $this->actingAs($this->admin)->get("/admin/categories/{$categorie->id}")
            ->assertOk()->assertSee('Japonais débutant');
    }
}
