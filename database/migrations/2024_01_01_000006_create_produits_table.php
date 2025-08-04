<?php
// database/migrations/2024_01_01_000006_create_produits_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('effet_id')->constrained()->onDelete('cascade');
            $table->string('code', 50)->nullable();
            $table->text('titre');
            $table->text('description')->nullable();
            $table->integer('ordre')->default(0);
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->timestamps();
            
            $table->index('effet_id');
            $table->index('ordre');
        });
    }

    public function down()
    {
        Schema::dropIfExists('produits');
    }
};