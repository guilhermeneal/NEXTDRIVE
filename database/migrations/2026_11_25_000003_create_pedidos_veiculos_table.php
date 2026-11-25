<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos_veiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('veiculo_id')->nullable()->constrained()->nullOnDelete();
            $table->string('veiculo_nome', 210);
            $table->string('tipo', 20);
            $table->string('estado', 20)->default('pendente');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['estado', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos_veiculos');
    }
};
