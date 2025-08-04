<?php
// database/migrations/2024_01_01_000015_create_fichiers_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Table des fichiers
        Schema::create('fichiers', function (Blueprint $table) {
            $table->id();
            $table->string('nom_original');
            $table->string('nom_stockage');
            $table->string('chemin', 500);
            $table->integer('taille');
            $table->string('type_mime', 100);
            $table->string('extension', 10)->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index('uploaded_by');
            $table->index('type_mime');
        });

        // Table de liaison fichiers-entités
        Schema::create('fichiers_entites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fichier_id')->constrained()->onDelete('cascade');
            $table->string('entite_type', 100);
            $table->unsignedBigInteger('entite_id');
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index(['entite_type', 'entite_id']);
            $table->index('fichier_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('fichiers_entites');
        Schema::dropIfExists('fichiers');
    }
};