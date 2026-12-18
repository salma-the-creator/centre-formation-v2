<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('telephone', 20);
            $table->string('specialite', 150);
            $table->string('diplome', 150)->nullable();
            $table->unsignedTinyInteger('experience')->default(0); // en années
            $table->decimal('tarif_horaire', 10, 2)->default(0);   // DH / heure
            $table->string('photo')->nullable();
            $table->enum('statut', ['actif', 'inactif', 'archive'])->default('actif');
            $table->timestamps();

            $table->index(['nom', 'prenom']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formateurs');
    }
};
