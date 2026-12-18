<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Numéro 000007 : la migration groupes (Membre B) doit porter le numéro 000006
 * pour être exécutée AVANT celle-ci (clé étrangère groupe_id).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->restrictOnDelete();
            $table->foreignId('groupe_id')->constrained('groupes')->restrictOnDelete();
            $table->date('date_inscription');
            $table->decimal('montant_convenu', 10, 2);  // copié depuis formations.prix au moment de l'inscription
            $table->enum('statut', ['en_attente', 'confirmee', 'annulee'])->default('en_attente');
            $table->text('observation')->nullable();
            $table->timestamps();

            $table->unique(['etudiant_id', 'groupe_id']); // pas de doublon
            $table->index(['groupe_id', 'statut']);       // calcul des places libres
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
