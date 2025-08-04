<?php
// database/migrations/2024_01_01_000009_create_realisations_trimestrielles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('realisations_trimestrielles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activite_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('trimestre');
            $table->year('annee');
            $table->decimal('valeur_realisee', 15, 2)->default(0);
            $table->decimal('taux_execution', 5, 2)->default(0);
            $table->text('commentaires')->nullable();
            $table->text('obstacles')->nullable();
            $table->text('mesures_correctives')->nullable();
            $table->foreignId('saisie_par')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('saisie_le')->useCurrent();
            $table->foreignId('valide_par')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('valide_le')->nullable();
            $table->enum('statut', ['brouillon', 'saisie', 'valide'])->default('brouillon');
            $table->timestamps();
            
            $table->unique(['activite_id', 'trimestre', 'annee']);
            $table->index(['trimestre', 'annee']);
            $table->index('statut');
        });
    }

    public function down()
    {
        Schema::dropIfExists('realisations_trimestrielles');
    }
};