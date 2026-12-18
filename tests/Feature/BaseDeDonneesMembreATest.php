<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Etudiant;
use App\Models\Formateur;
use App\Models\Formation;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BaseDeDonneesMembreATest extends TestCase
{
    use RefreshDatabase;

    public function test_le_seeder_cree_les_donnees_du_cahier_des_charges(): void
    {
        $this->seed();

        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->assertSame(5, Formation::count());
        $this->assertSame(['Ahmed', 'Mohamed', 'Salma'], Formateur::orderBy('prenom')->pluck('prenom')->all());

        $sara = Etudiant::where('matricule', 'ET001')->firstOrFail();
        $this->assertSame('Sara Alami', $sara->nom_complet);
        $this->assertSame('sara.alami@centre.ma', $sara->user->email);
        $this->assertTrue($sara->user->isEtudiant());
    }

    public function test_relations_user_etudiant_formateur_categorie_formation(): void
    {
        $etudiant = Etudiant::factory()->create();
        $formateur = Formateur::factory()->create();
        $formation = Formation::factory()->create();

        $this->assertTrue($etudiant->user->etudiant->is($etudiant));
        $this->assertTrue($formateur->user->formateur->is($formateur));
        $this->assertTrue($formateur->user->isFormateur());
        $this->assertTrue($formation->categorie->formations->first()->is($formation));
    }

    public function test_le_mot_de_passe_est_hache(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $this->assertNotSame('secret123', $user->getRawOriginal('password'));
    }

    public function test_le_matricule_est_unique(): void
    {
        Etudiant::factory()->create(['matricule' => 'ET100']);

        $this->expectException(QueryException::class);
        Etudiant::factory()->create(['matricule' => 'ET100']);
    }

    public function test_la_cin_est_unique_si_renseignee_mais_peut_etre_vide(): void
    {
        Etudiant::factory()->count(2)->create(['cin' => null]);
        Etudiant::factory()->create(['cin' => 'X1']);

        $this->expectException(QueryException::class);
        Etudiant::factory()->create(['cin' => 'X1']);
    }

    public function test_le_code_formation_est_unique(): void
    {
        Formation::factory()->create(['code' => 'F900']);

        $this->expectException(QueryException::class);
        Formation::factory()->create(['code' => 'F900']);
    }

    public function test_une_categorie_utilisee_ne_peut_pas_etre_supprimee(): void
    {
        $categorie = Categorie::factory()->create();
        Formation::factory()->create(['categorie_id' => $categorie->id]);

        $this->expectException(QueryException::class);
        $categorie->delete();
    }

    public function test_un_compte_avec_fiche_etudiant_ne_peut_pas_etre_supprime(): void
    {
        $etudiant = Etudiant::factory()->create();

        $this->expectException(QueryException::class);
        $etudiant->user->delete();
    }
}
