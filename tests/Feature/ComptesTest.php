<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ComptesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create(['name' => 'Admin Principal']);
    }

    public function test_seul_l_admin_accede_aux_comptes(): void
    {
        $this->get('/admin/comptes')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())->get('/admin/comptes')->assertForbidden();
        $this->actingAs(User::factory()->formateur()->create())->get('/admin/comptes/create')->assertForbidden();
    }

    public function test_liste_avec_recherche_et_filtre_par_role(): void
    {
        User::factory()->create(['name' => 'Sara Alami', 'email' => 'sara@centre.ma']);
        User::factory()->formateur()->create(['name' => 'Ahmed Benali']);

        $this->actingAs($this->admin)->get('/admin/comptes')
            ->assertOk()->assertSee('Sara Alami')->assertSee('Ahmed Benali');

        $this->actingAs($this->admin)->get('/admin/comptes?recherche=sara@')
            ->assertSee('Sara Alami')->assertDontSee('Ahmed Benali');

        $this->actingAs($this->admin)->get('/admin/comptes?role=formateur')
            ->assertSee('Ahmed Benali')->assertDontSee('Sara Alami');
    }

    public function test_la_liste_est_paginee(): void
    {
        User::factory()->count(15)->create();

        $this->actingAs($this->admin)->get('/admin/comptes')
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->count() === 10 && $users->total() === 16);
    }

    public function test_l_admin_cree_un_compte_avec_mot_de_passe_hache(): void
    {
        $this->actingAs($this->admin)->post('/admin/comptes', [
            'name' => 'Nouveau Formateur',
            'email' => 'nouveau@centre.ma',
            'role' => 'formateur',
            'password' => 'motdepasse1',
            'password_confirmation' => 'motdepasse1',
        ])->assertRedirect('/admin/comptes')->assertSessionHas('success');

        $user = User::where('email', 'nouveau@centre.ma')->firstOrFail();
        $this->assertSame('formateur', $user->role);
        $this->assertTrue(Hash::check('motdepasse1', $user->password));
    }

    public function test_l_email_doit_etre_unique_avec_message_francais(): void
    {
        User::factory()->create(['email' => 'pris@centre.ma']);

        $this->actingAs($this->admin)->post('/admin/comptes', [
            'name' => 'Doublon',
            'email' => 'pris@centre.ma',
            'role' => 'etudiant',
            'password' => 'motdepasse1',
            'password_confirmation' => 'motdepasse1',
        ])->assertSessionHasErrors(['email' => 'Cette valeur de email est déjà utilisée.']);

        $this->assertSame(1, User::where('email', 'pris@centre.ma')->count());
    }

    public function test_un_role_inconnu_est_refuse(): void
    {
        $this->actingAs($this->admin)->post('/admin/comptes', [
            'name' => 'X', 'email' => 'x@centre.ma', 'role' => 'superadmin',
            'password' => 'motdepasse1', 'password_confirmation' => 'motdepasse1',
        ])->assertSessionHasErrors('role');
    }

    public function test_l_admin_modifie_le_role_d_un_compte(): void
    {
        $user = User::factory()->create(['role' => 'etudiant']);

        $this->actingAs($this->admin)->put("/admin/comptes/{$user->id}", [
            'name' => $user->name,
            'email' => $user->email, // même email : autorisé (ignore lui-même)
            'role' => 'formateur',
        ])->assertRedirect('/admin/comptes')->assertSessionHasNoErrors();

        $this->assertSame('formateur', $user->fresh()->role);
    }

    public function test_l_admin_ne_peut_pas_changer_son_propre_role(): void
    {
        $this->actingAs($this->admin)->put("/admin/comptes/{$this->admin->id}", [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => 'etudiant',
        ])->assertSessionHasErrors('role');

        $this->assertSame('admin', $this->admin->fresh()->role);
    }

    public function test_le_role_d_un_compte_lie_a_une_fiche_ne_change_pas(): void
    {
        $etudiant = Etudiant::factory()->create();

        $this->actingAs($this->admin)->put("/admin/comptes/{$etudiant->user_id}", [
            'name' => $etudiant->user->name,
            'email' => $etudiant->user->email,
            'role' => 'admin',
        ])->assertSessionHasErrors('role');

        $this->assertSame('etudiant', $etudiant->user->fresh()->role);
    }

    public function test_l_admin_reinitialise_le_mot_de_passe(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->put("/admin/comptes/{$user->id}/mot-de-passe", [
            'password' => 'reinitialise1',
            'password_confirmation' => 'reinitialise1',
        ])->assertRedirect("/admin/comptes/{$user->id}/edit")->assertSessionHas('success');

        $this->assertTrue(Hash::check('reinitialise1', $user->fresh()->password));
    }

    public function test_les_pages_creation_et_modification_s_affichent(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->get('/admin/comptes/create')->assertOk()->assertSee('Nouveau compte');
        $this->actingAs($this->admin)->get("/admin/comptes/{$user->id}/edit")
            ->assertOk()->assertSee($user->email)->assertSee('Réinitialiser le mot de passe');
    }
}
