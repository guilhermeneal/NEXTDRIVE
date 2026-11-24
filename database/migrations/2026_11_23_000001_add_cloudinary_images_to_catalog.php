<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('veiculos', function (Blueprint $table) {
            $table->string('imagem_public_id', 255)->nullable()->after('imagem_url');
        });

        Schema::table('categorias', function (Blueprint $table) {
            $table->string('imagem_url', 2048)->nullable()->after('descricao');
            $table->string('imagem_public_id', 255)->nullable()->after('imagem_url');
        });
    }

    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->dropColumn(['imagem_url', 'imagem_public_id']);
        });

        Schema::table('veiculos', function (Blueprint $table) {
            $table->dropColumn('imagem_public_id');
        });
    }
};
