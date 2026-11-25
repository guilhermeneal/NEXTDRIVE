<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensagem_contactos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->string('email');
            $table->string('assunto', 150);
            $table->text('mensagem');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensagem_contactos');
    }
};
