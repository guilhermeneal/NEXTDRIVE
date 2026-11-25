<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Veiculo;
use Illuminate\Database\Seeder;
use RuntimeException;

class InventarioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $inventario = [
            'Audi' => [
                ['A3 Sportback', 'Citadinos', 2022, 28900, 36000],
                ['A4 Avant', 'Familiares', 2021, 37900, 52000],
                ['Q3', 'SUV', 2023, 42900, 28000],
                ['Q5', 'SUV', 2022, 51900, 41000],
                ['e-tron', 'Elétricos', 2023, 58900, 24000],
            ],
            'BMW' => [
                ['Série 1', 'Citadinos', 2022, 29900, 33000],
                ['Série 3', 'Familiares', 2021, 38900, 49000],
                ['X1', 'SUV', 2023, 41900, 27000],
                ['X3', 'SUV', 2022, 52900, 39000],
                ['i4', 'Elétricos', 2024, 59900, 18000],
            ],
            'BYD' => [
                ['Dolphin', 'Elétricos', 2024, 28900, 12000],
                ['Atto 3', 'Elétricos', 2023, 35900, 21000],
                ['Seal', 'Elétricos', 2024, 44900, 9000],
                ['Seal U', 'SUV', 2024, 42900, 11000],
                ['Han', 'Elétricos', 2023, 57900, 19000],
            ],
            'Citroën' => [
                ['C3', 'Citadinos', 2022, 16900, 30000],
                ['C4', 'Familiares', 2023, 24900, 22000],
                ['C5 Aircross', 'SUV', 2022, 31900, 37000],
                ['Berlingo', 'Comerciais', 2021, 21900, 58000],
                ['Ami', 'Elétricos', 2024, 8900, 3000],
            ],
            'Dacia' => [
                ['Sandero', 'Citadinos', 2023, 15900, 18000],
                ['Duster', 'SUV', 2022, 22900, 32000],
                ['Jogger', 'Familiares', 2023, 24900, 21000],
                ['Spring', 'Elétricos', 2024, 17900, 7000],
                ['Logan', 'Familiares', 2021, 13900, 46000],
            ],
            'Ferrari' => [
                ['Roma', 'Desportivos', 2022, 219000, 12000],
                ['296 GTB', 'Desportivos', 2023, 289000, 6000],
                ['Purosangue', 'SUV', 2024, 449000, 3000],
                ['SF90 Stradale', 'Desportivos', 2022, 389000, 9000],
                ['Portofino', 'Desportivos', 2021, 199000, 18000],
            ],
            'Fiat' => [
                ['500', 'Citadinos', 2022, 16900, 26000],
                ['Panda', 'Citadinos', 2021, 12900, 39000],
                ['600e', 'Elétricos', 2024, 31900, 8000],
                ['Tipo', 'Familiares', 2022, 18900, 34000],
                ['Ducato', 'Comerciais', 2021, 27900, 62000],
            ],
            'Ford' => [
                ['Puma', 'SUV', 2023, 25900, 19000],
                ['Focus', 'Familiares', 2022, 23900, 31000],
                ['Kuga', 'SUV', 2023, 33900, 23000],
                ['Mustang Mach-E', 'Elétricos', 2022, 46900, 27000],
                ['Ranger', 'Comerciais', 2021, 41900, 44000],
            ],
            'Lamborghini' => [
                ['Huracán', 'Desportivos', 2022, 249000, 9000],
                ['Urus', 'SUV', 2023, 289000, 11000],
                ['Revuelto', 'Desportivos', 2024, 549000, 2000],
                ['Aventador', 'Desportivos', 2021, 399000, 14000],
                ['Gallardo', 'Desportivos', 2013, 139000, 39000],
            ],
            'Mercedes-Benz' => [
                ['Classe A', 'Citadinos', 2022, 31900, 28000],
                ['Classe C', 'Familiares', 2021, 42900, 43000],
                ['GLA', 'SUV', 2023, 39900, 20000],
                ['GLC', 'SUV', 2022, 55900, 35000],
                ['EQE', 'Elétricos', 2023, 69900, 16000],
            ],
            'Nissan' => [
                ['Juke', 'SUV', 2022, 21900, 27000],
                ['Qashqai', 'SUV', 2023, 32900, 21000],
                ['X-Trail', 'SUV', 2022, 38900, 33000],
                ['Leaf', 'Elétricos', 2021, 19900, 41000],
                ['Micra', 'Citadinos', 2020, 13900, 49000],
            ],
            'Peugeot' => [
                ['208', 'Citadinos', 2023, 20900, 17000],
                ['2008', 'SUV', 2022, 26900, 29000],
                ['308', 'Familiares', 2023, 28900, 16000],
                ['3008', 'SUV', 2022, 34900, 31000],
                ['5008', 'Familiares', 2021, 32900, 42000],
            ],
            'Porsche' => [
                ['911 Carrera', 'Desportivos', 2022, 149000, 14000],
                ['Taycan', 'Elétricos', 2023, 109000, 12000],
                ['Macan', 'SUV', 2022, 69900, 26000],
                ['Cayenne', 'SUV', 2021, 89900, 38000],
                ['Panamera', 'Desportivos', 2022, 99900, 22000],
            ],
            'Renault' => [
                ['Clio', 'Citadinos', 2023, 18900, 15000],
                ['Captur', 'SUV', 2022, 23900, 28000],
                ['Megane E-Tech', 'Elétricos', 2023, 35900, 13000],
                ['Austral', 'SUV', 2024, 38900, 9000],
                ['Arkana', 'SUV', 2022, 29900, 25000],
            ],
            'Tesla' => [
                ['Model X', 'SUV', 2022, 74900, 35000],
                ['Model 3', 'Elétricos', 2023, 39900, 22000],
                ['Model Y', 'SUV', 2023, 45900, 18000],
                ['Model S', 'Elétricos', 2021, 69900, 41000],
                ['Model 3 Performance', 'Desportivos', 2024, 51900, 8000],
            ],
            'Toyota' => [
                ['Yaris', 'Citadinos', 2022, 19900, 24000],
                ['Corolla', 'Familiares', 2023, 27900, 19000],
                ['C-HR', 'SUV', 2022, 28900, 26000],
                ['RAV4', 'SUV', 2023, 39900, 17000],
                ['Prius', 'Familiares', 2021, 26900, 36000],
            ],
            'Volkswagen' => [
                ['Polo', 'Citadinos', 2022, 19900, 25000],
                ['Golf', 'Familiares', 2023, 29900, 18000],
                ['T-Roc', 'SUV', 2022, 31900, 27000],
                ['Tiguan', 'SUV', 2023, 39900, 21000],
                ['ID.4', 'Elétricos', 2022, 43900, 23000],
            ],
        ];

        $categorias = Categoria::query()->pluck('id', 'nome');
        $descricaoDemo = 'Anúncio de demonstração do catálogo NextDrive. Confirme disponibilidade, equipamento e condições com a nossa equipa.';

        foreach ($inventario as $marca => $veiculos) {
            foreach ($veiculos as [$modelo, $nomeCategoria, $ano, $preco, $quilometragem]) {
                if (! isset($categorias[$nomeCategoria])) {
                    throw new RuntimeException("A categoria {$nomeCategoria} não existe.");
                }

                Veiculo::firstOrCreate(
                    ['marca' => $marca, 'modelo' => $modelo],
                    [
                        'categoria_id' => $categorias[$nomeCategoria],
                        'ano' => $ano,
                        'preco' => $preco,
                        'quilometragem' => $quilometragem,
                        'descricao' => $descricaoDemo,
                        'vendido' => false,
                    ],
                );
            }
        }
    }
}
