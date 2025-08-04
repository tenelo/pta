<?php
// database/migrations/2024_01_01_000012_create_budgets_activites_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('budgets_activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activite_id')->constrained()->onDelete('cascade');
            $table->year('annee');
            $table->decimal('budget_previsionnel', 15, 2)->default(0);
            $table->decimal('budget_alloue', 15, 2)->default(0);
            $table->decimal('budget_execute', 15, 2)->default(0);
            $table->string('source_financement')->nullable();
            $table->string('partenaire_financier')->nullable();
            $table->timestamps();
            
            $table->unique(['activite_id', 'annee']);
            $table->index('annee');
        });
    }

    public function down()
    {
        Schema::dropIfExists('budgets_activites');
    }
};