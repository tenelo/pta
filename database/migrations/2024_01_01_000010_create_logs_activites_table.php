<?php
// database/migrations/2024_01_01_000010_create_logs_activites_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('logs_activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action', 100);
            $table->string('entite_type', 100)->nullable();
            $table->unsignedBigInteger('entite_id')->nullable();
            $table->json('details')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
            
            $table->index(['user_id', 'action']);
            $table->index(['entite_type', 'entite_id']);
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('logs_activites');
    }
};