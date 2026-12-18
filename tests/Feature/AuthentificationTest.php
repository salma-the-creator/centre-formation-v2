<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthentificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_accueil_envoie_vers_la_connexion_ou_le_tableau_de_bord(): void
    {
        $this->get('/')->assertRedirect('/login');

        $this->actingAs(User::factory()->admin()->create())
            ->get('/')->assertRedirect('/admin');
    }

    public function test_la_page_de_connexion_s_affiche(): void
    {
        $this->get('/login')->assertOk()->assertSee('Se souvenir de moi');
    }

    public static function roles(): array
    {
        return [
            'admin' => ['admin', '/admin'],
            'formateur' => ['formateur', '/formateur'],
            'etudiant' => ['etudiant', '/etudiant'],
        ];
    }

    #[DataProvider('roles')]
    public function test_connexion_redirige_vers_le_tableau_de_bord_du_role(string $role, string $url): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect($url);

        $this->assertAuthenticatedAs($user);
        $this->get($url)->assertOk();
    }

    public function test_mauvais_mot_de_passe_refuse_avec_message_francais(): void
    {
        $user = User::factory()->create();

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'faux'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Ces identifiants ne correspondent à aucun compte.']);

        $this->assertGuest();
    }

    public function test_se_souvenir_de_moi_cree_un_cookie(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => 'on']);

        $response->assertCookie(auth()->guard()->getRecallerName());
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_deconnexion(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/profil')->assertRedirect('/login');
    }

    public function test_un_utilisateur_connecte_qui_ouvre_login_va_vers_son_espace(): void
    {
        $this->actingAs(User::factory()->formateur()->create())
            ->get('/login')
            ->assertRedirect('/formateur');
    }

    public function test_acces_direct_par_url_a_l_espace_d_un_autre_role_bloque(): void
    {
        $etudiant = User::factory()->create(['role' => 'etudiant']);
        $formateur = User::factory()->formateur()->create();

        $this->actingAs($etudiant)->get('/admin')->assertForbidden();
        $this->actingAs($etudiant)->get('/formateur')->assertForbidden();
        $this->actingAs($formateur)->get('/admin')->assertForbidden();
        $this->actingAs($formateur)->get('/etudiant')->assertForbidden();
    }

    public function test_changer_son_mot_de_passe_depuis_le_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profil')->assertOk()->assertSee($user->email);

        $this->actingAs($user)
            ->put('/profil/mot-de-passe', [
                'current_password' => 'password',
                'password' => 'nouveau-mdp-123',
                'password_confirmation' => 'nouveau-mdp-123',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('nouveau-mdp-123', $user->fresh()->password));
    }

    public function test_changer_son_mot_de_passe_exige_l_ancien(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put('/profil/mot-de-passe', [
                'current_password' => 'faux',
                'password' => 'nouveau-mdp-123',
                'password_confirmation' => 'nouveau-mdp-123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_mot_de_passe_oublie_envoie_un_lien_par_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/mot-de-passe-oublie', ['email' => $user->email])->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_mot_de_passe_oublie_ne_revele_pas_si_le_compte_existe(): void
    {
        Notification::fake();

        $this->post('/mot-de-passe-oublie', ['email' => 'inconnu@centre.ma'])
            ->assertSessionHas('success')
            ->assertSessionHasNoErrors();

        Notification::assertNothingSent();
    }

    public function test_reinitialisation_du_mot_de_passe_avec_le_lien(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/mot-de-passe-oublie', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $this->get('/reinitialiser-mot-de-passe/'.$notification->token.'?email='.$user->email)->assertOk();

            $this->post('/reinitialiser-mot-de-passe', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'nouveau-mdp-123',
                'password_confirmation' => 'nouveau-mdp-123',
            ])->assertRedirect('/login')->assertSessionHasNoErrors();

            return true;
        });

        $this->assertTrue(Hash::check('nouveau-mdp-123', $user->fresh()->password));
    }

    public function test_un_mot_de_passe_cree_est_toujours_hache(): void
    {
        $user = User::create([
            'name' => 'Test', 'email' => 'test@centre.ma', 'password' => 'en-clair-123', 'role' => 'admin',
        ]);

        $this->assertNotSame('en-clair-123', $user->getRawOriginal('password'));
        $this->assertTrue(Hash::check('en-clair-123', $user->getRawOriginal('password')));
    }
}
