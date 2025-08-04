<?php
// database/migrations/2024_01_01_000011_create_notifications_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('titre');
            $table->text('message');
            $table->enum('type', ['info', 'succes', 'attention', 'erreur'])->default('info');
            $table->boolean('lue')->default(false);
            $table->timestamp('lue_le')->nullable();
            $table->string('url_action', 500)->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'lue']);
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};