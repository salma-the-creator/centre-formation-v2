<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('intitule', 150);
            $table->text('description')->nullable();
            $table->foreignId('categorie_id')->constrained('categories')->restrictOnDelete();
            $table->unsignedSmallInteger('duree');            // en heures
            $table->decimal('prix', 10, 2);                   // DH
            $table->enum('niveau', ['debutant', 'intermediaire', 'avance'])->default('debutant');
            $table->string('image')->nullable();
            $table->boolean('disponible')->default(true);     // visible / ouverte aux inscriptions
            $table->boolean('archivee')->default(false);      // formation avec historique : archivée, jamais supprimée
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
