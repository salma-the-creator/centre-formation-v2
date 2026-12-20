
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salles', function (Blueprint $table) {
            $table->id();

            $table->string('nom', 100)->unique();

            $table->unsignedSmallInteger('capacite');

            $table->enum('type', [
                'informatique',
                'cours',
                'conference'
            ]);

            $table->json('equipements')->nullable();

            $table->enum('statut', [
                'en_service',
                'hors_service'
            ])->default('en_service');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salles');
    }
};
