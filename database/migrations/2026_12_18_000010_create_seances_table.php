
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('groupe_id')
                ->constrained('groupes')
                ->restrictOnDelete();

            $table->foreignId('salle_id')
                ->constrained('salles')
                ->restrictOnDelete();

            $table->date('date');

            $table->time('heure_debut');
            $table->time('heure_fin');

            $table->text('contenu')->nullable();

            $table->enum('statut', [
                'planifiee',
                'realisee',
                'annulee'
            ])->default('planifiee');

            $table->timestamps();

            $table->index(['date', 'salle_id']);
            $table->index(['date', 'groupe_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};
