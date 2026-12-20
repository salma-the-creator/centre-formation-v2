
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groupes', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('formation_id')
                ->constrained('formations')
                ->restrictOnDelete();

            $table->foreignId('formateur_id')
                ->constrained('formateurs')
                ->restrictOnDelete();

            // Informations du groupe
            $table->string('nom', 100);
            $table->date('date_debut');
            $table->date('date_fin');

            // Capacité maximale
            $table->unsignedSmallInteger('capacite');

            // Statut du groupe
            $table->enum('statut', [
                'planifie',
                'en_cours',
                'termine'
            ])->default('planifie');

            $table->timestamps();

            $table->index(['formation_id', 'statut']);
            $table->index(['formateur_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groupes');
    }
};
