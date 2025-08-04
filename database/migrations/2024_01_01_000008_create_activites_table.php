<?php
// database/migrations/2024_01_01_000008_create_activites_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('action_id')->constrained()->onDelete('cascade');
            $table->string('code', 50)->nullable();
            $table->text('titre');
            $table->text('description')->nullable();
            $table->string('indicateur')->nullable();
            $table->string('unite_mesure', 100)->nullable();
            
            // Classifications
            $table->boolean('reforme_identifiee')->default(false);
            $table->boolean('reforme_2023')->default(false);
            $table->boolean('reforme_cle')->default(false);
            $table->boolean('realisation_majeure')->default(false);
            
            // Réalisation 2022
            $table->decimal('realisation_2022', 15, 2)->default(0);
            
            // Objectifs par trimestre 2023
            $table->decimal('objectif_trim1', 15, 2)->default(0);
            $table->decimal('objectif_trim2', 15, 2)->default(0);
            $table->decimal('objectif_trim3', 15, 2)->default(0);
            $table->decimal('objectif_trim4', 15, 2)->default(0);
            $table->decimal('objectif_annuel', 15, 2)->default(0);
            
            $table->integer('ordre')->default(0);
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->timestamps();
            
            $table->index('action_id');
            $table->index('ordre');
            $table->index('reforme_identifiee');
            $table->index('reforme_2023');
            $table->index('reforme_cle');
            $table->index('realisation_majeure');
        });
    }

    public function down()
    {
        Schema::dropIfExists('activites');
    }
};