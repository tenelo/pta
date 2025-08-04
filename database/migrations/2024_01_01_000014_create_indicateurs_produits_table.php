<?php
// database/migrations/2024_01_01_000014_create_indicateurs_produits_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('indicateurs_produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->string('nom');
            $table->string('unite_mesure', 100)->nullable();
            $table->decimal('valeur_base', 15, 2)->nullable();
            $table->year('annee_base')->nullable();
            $table->decimal('valeur_cible', 15, 2)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index('produit_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('indicateurs_produits');
    }
};