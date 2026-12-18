<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * L'email n'est PAS ici : il est uniquement dans users (règle §8).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->string('matricule', 20)->unique();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->date('date_naissance');
            $table->enum('sexe', ['M', 'F'])->nullable();
            $table->string('cin', 20)->nullable()->unique(); // NULL multiples autorisés
            $table->string('telephone', 20);                  // texte : garde le 0 initial et le +212
            $table->string('adresse')->nullable();
            $table->string('photo')->nullable();              // chemin dans storage/app/public
            $table->date('date_inscription');
            $table->enum('statut', ['actif', 'inactif', 'archive'])->default('actif');
            $table->timestamps();

            $table->index(['nom', 'prenom']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
