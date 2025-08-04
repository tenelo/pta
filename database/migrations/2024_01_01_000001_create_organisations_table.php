<?php
// database/migrations/2024_01_01_000001_create_organisations_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('organisations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('nom');
            $table->text('nom_complet')->nullable();
            $table->text('description')->nullable();
            $table->text('adresse')->nullable();
            $table->string('telephone', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->timestamps();
            
            $table->index('code');
            $table->index('statut');
        });
    }

    public function down()
    {
        Schema::dropIfExists('organisations');
    }
};