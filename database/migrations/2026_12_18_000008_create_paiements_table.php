
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inscription_id')
                ->constrained('inscriptions')
                ->restrictOnDelete();

            $table->string('numero_recu', 50)->unique();

            $table->decimal('montant', 10, 2);
            $table->date('date_paiement');

            $table->enum('mode', [
                'especes',
                'virement',
                'cheque'
            ]);

            $table->text('observation')->nullable();

            $table->timestamps();

            $table->index('date_paiement');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
