<?php
// database/migrations/2024_01_01_000013_create_responsables_activites_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('responsables_activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activite_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type_responsabilite', ['principal', 'secondaire', 'contributeur'])->default('principal');
            $table->timestamps();
            
            $table->unique(['activite_id', 'user_id']);
            $table->index('type_responsabilite');
        });
    }

    public function down()
    {
        Schema::dropIfExists('responsables_activites');
    }
};