<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nome' => 'Desportivos',
                'descricao' => 'Veículos com desempenho e condução desportiva.',
            ],
            [
                'nome' => 'Familiares',
                'descricao' => 'Veículos espaçosos e confortáveis para o dia a dia em família.',
            ],
            [
                'nome' => 'Comerciais',
                'descricao' => 'Veículos práticos para trabalho e transporte de carga.',
            ],
            [
                'nome' => 'Elétricos',
                'descricao' => 'Veículos totalmente elétricos, sem emissões pelo escape.',
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(
                ['nome' => $categoria['nome']],
                ['descricao' => $categoria['descricao']],
            );
        }
    }
}
