
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inscription_id')
                ->constrained('inscriptions')
                ->restrictOnDelete();

            $table->foreignId('seance_id')
                ->constrained('seances')
                ->restrictOnDelete();

            $table->enum('etat', [
                'present',
                'absent',
                'retard',
                'absence_justifiee'
            ]);

            $table->text('observation')->nullable();

            $table->timestamps();

            $table->unique(
                ['inscription_id', 'seance_id'],
                'presences_inscription_seance_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presences');
    }
};
