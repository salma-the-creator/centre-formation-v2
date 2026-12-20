<?php

namespace Tests\Feature;

use App\Mail\MessageContact;
use App\Models\Categorie;
use App\Models\Formation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EspacePublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_pages_publiques_s_affichent_sans_connexion(): void
    {
        $this->get('/')->assertOk()->assertSee('Bienvenue')->assertSee('Se connecter');
        $this->get('/le-centre')->assertOk()->assertSee('Le centre');
        $this->get('/formations')->assertOk()->assertSee('Catalogue des formations');
        $this->get('/contact')->assertOk()->assertSee('Envoyer');
    }

    public function test_un_utilisateur_connecte_voit_le_lien_vers_son_espace(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/')->assertOk()->assertSee('Mon espace')->assertDontSee('Se connecter');
    }

    public function test_l_accueil_montre_les_formations_du_catalogue_seulement(): void
    {
        Formation::factory()->create(['intitule' => 'Laravel avancé']);
        Formation::factory()->create(['intitule' => 'Ancienne formation', 'archivee' => true]);
        Formation::factory()->create(['intitule' => 'Formation fermée', 'disponible' => false]);

        $this->get('/')
            ->assertSee('Laravel avancé')
            ->assertDontSee('Ancienne formation')
            ->assertDontSee('Formation fermée');
    }

    public function test_catalogue_recherche_et_filtre_par_categorie(): void
    {
        $info = Categorie::factory()->create(['nom' => 'Informatique']);
        $langues = Categorie::factory()->create(['nom' => 'Langues']);

        Formation::factory()->create([
            'intitule' => 'Laravel',
            'categorie_id' => $info->id,
        ]);

        Formation::factory()->create([
            'intitule' => 'Anglais',
            'categorie_id' => $langues->id,
        ]);

        $this->get('/formations?recherche=lara')
            ->assertOk()
            ->assertViewHas('formations', function ($formations) {
                return $formations->total() === 1
                    && $formations->first()->intitule === 'Laravel';
            });

        $this->get("/formations?categorie={$langues->id}")
            ->assertOk()
            ->assertViewHas('formations', function ($formations) {
                return $formations->total() === 1
                    && $formations->first()->intitule === 'Anglais';
            });
    }

    public function test_le_catalogue_est_pagine(): void
    {
        Formation::factory()->count(11)->create();

        $this->get('/formations')
            ->assertViewHas('formations', fn($f) => $f->count() === 9 && $f->total() === 11);
    }

    public function test_detail_d_une_formation_du_catalogue(): void
    {
        $formation = Formation::factory()->create([
            'intitule' => 'Développement web',
            'description' => 'HTML, CSS, PHP et Laravel.',
            'prix' => 2500,
        ]);

        $this->get("/formations/{$formation->id}")
            ->assertOk()
            ->assertSee('Développement web')
            ->assertSee('HTML, CSS, PHP et Laravel.')
            ->assertSee('2 500,00 DH');
    }

    public function test_une_formation_archivee_ou_indisponible_renvoie_404(): void
    {
        $archivee = Formation::factory()->create(['archivee' => true]);
        $fermee = Formation::factory()->create(['disponible' => false]);

        $this->get("/formations/{$archivee->id}")->assertNotFound();
        $this->get("/formations/{$fermee->id}")->assertNotFound();
    }

    public function test_le_formulaire_de_contact_envoie_un_email(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'nom' => 'Karim Idrissi',
            'email' => 'karim@example.com',
            'sujet' => 'Formation Laravel',
            'message' => 'Bonjour, quelles sont les prochaines dates ?',
        ])->assertRedirect('/contact')->assertSessionHas('success');

        Mail::assertSent(MessageContact::class, function (MessageContact $mail) {
            return $mail->hasTo(config('mail.from.address'))
                && $mail->hasReplyTo('karim@example.com')
                && $mail->donnees['sujet'] === 'Formation Laravel';
        });
    }

    public function test_le_contact_valide_les_champs_en_francais(): void
    {
        Mail::fake();

        $this->post('/contact', ['email' => 'pas-un-email', 'message' => 'court'])
            ->assertSessionHasErrors([
                'nom' => 'Le champ nom est obligatoire.',
                'email' => 'Le champ email doit être une adresse email valide.',
                'sujet' => 'Le champ sujet est obligatoire.',
                'message' => 'Le champ message doit contenir au moins 10 caractères.',
            ]);

        Mail::assertNothingSent();
    }
}
