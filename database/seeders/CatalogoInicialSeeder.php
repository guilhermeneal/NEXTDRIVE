<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Veiculo;
use Illuminate\Database\Seeder;
use RuntimeException;

class CatalogoInicialSeeder extends Seeder
{
    public function run(): void
    {
        $inventario = [
            'Audi' => [
                ['A3 Sportback', 'Citadinos', 2022, 28900, 36000, 'vehicles/f1cd1035-1cb3-4986-abb3-a14c5c003907', 1795603706],
                ['Q3', 'SUV', 2023, 42900, 28000, 'vehicles/69662cfe-7a70-4ef6-b895-ea1090b5fcd2', 1795603719],
            ],
            'BMW' => [
                ['Série 1', 'Citadinos', 2022, 29900, 33000, 'vehicles/f276c9b7-aac4-419d-ae41-d30488dea70f', 1795603736],
                ['X1', 'SUV', 2023, 41900, 27000, 'vehicles/0e0d8226-1e97-491e-a201-424b37bd5d27', 1795606502],
            ],
            'BYD' => [
                ['Atto 3', 'SUV', 2023, 35900, 21000, 'vehicles/794c71a0-35cb-45d9-aeeb-ab56cfff210c', 1795603765],
                ['Dolphin', 'Elétricos', 2024, 28900, 12000, 'vehicles/27ea4dc6-bad9-4b51-829e-4946ff16e075', 1795603771],
            ],
            'Citroën' => [
                ['C3', 'Citadinos', 2022, 16900, 30000, 'vehicles/d8087d98-0f1e-40a5-8f6e-cbf9dbee9f9d', 1795603797],
                ['C4', 'Familiares', 2023, 24900, 22000, 'vehicles/8c7a03d9-4c95-49e3-9404-7c808883e9b0', 1795603802],
            ],
            'Dacia' => [
                ['Duster', 'SUV', 2022, 22900, 32000, 'vehicles/c6453b03-e14c-40e8-9159-8549be03748d', 1795603832],
                ['Sandero', 'Citadinos', 2023, 15900, 18000, 'vehicles/a510c61f-3e6e-4006-84fe-b98f36979c03', 1795603825],
            ],
            'Ferrari' => [
                ['Purosangue', 'SUV', 2024, 449000, 3000, 'vehicles/59bed020-5972-458c-99c0-6e094c5ecd25', 1795603867],
                ['Roma', 'Desportivos', 2022, 219000, 12000, 'vehicles/d1872176-6af4-4f33-a00d-f56297013dd1', 1795603855],
            ],
            'Fiat' => [
                ['500', 'Citadinos', 2022, 16900, 26000, null, null],
                ['Panda', 'Citadinos', 2021, 12900, 39000, 'vehicles/b794a59c-4ebe-468f-ab49-55e5dab720c4', 1795603897],
            ],
            'Ford' => [
                ['Kuga', 'SUV', 2023, 33900, 23000, 'vehicles/a1254c04-95a5-4c8e-ae9a-415b0f31bb8b', 1795603934],
                ['Puma', 'SUV', 2023, 25900, 19000, 'vehicles/177c119a-028a-4502-a774-581dc93e572a', 1795603923],
            ],
            'Lamborghini' => [
                ['Huracán', 'Desportivos', 2022, 249000, 9000, 'vehicles/34214695-36c9-4065-ae3d-3ec894d622aa', 1795603959],
                ['Urus', 'SUV', 2023, 289000, 11000, 'vehicles/9e17ec22-f5a5-43c1-be7a-ea62f5804886', 1795603966],
            ],
            'Mercedes-Benz' => [
                ['Classe A', 'Citadinos', 2022, 31900, 28000, 'vehicles/839cea9e-7c70-4201-afe6-d668a2ce6947', 1795603990],
                ['GLA', 'SUV', 2023, 39900, 20000, 'vehicles/f9ac987b-a984-4219-8906-50a748ce54cf', 1795604003],
            ],
            'Nissan' => [
                ['Juke', 'SUV', 2022, 21900, 27000, 'vehicles/9a9a81f4-4544-4141-a64e-130fd36f20b8', 1795604021],
                ['Qashqai', 'SUV', 2023, 32900, 21000, 'vehicles/31877619-055c-4235-a03a-4891b2426e3b', 1795604026],
            ],
            'Peugeot' => [
                ['2008', 'SUV', 2022, 26900, 29000, 'vehicles/b74b9978-dd4e-4e3c-b98b-21763dfaca53', 1795604056],
                ['208', 'Citadinos', 2023, 20900, 17000, 'vehicles/0a5cef16-0ab9-4578-97be-33a504af584a', 1795604050],
                ['3008', 'SUV', 2022, 34900, 31000, 'vehicles/13be11bd-daca-4317-9052-79d4c7976e04', 1795604067],
            ],
            'Porsche' => [
                ['911 Carrera', 'Desportivos', 2022, 149000, 14000, 'vehicles/314ed683-970c-4182-b538-457801dff41d', 1795604080],
                ['Cayenne', 'SUV', 2021, 89900, 38000, 'vehicles/b5b03834-ff2c-4368-87e3-ab13d9333f60', 1795604099],
            ],
            'Renault' => [
                ['Captur', 'SUV', 2022, 23900, 28000, 'vehicles/d2958579-f66d-47fa-9df9-592ccf3a2fcc', 1795604118],
                ['Clio', 'Citadinos', 2023, 18900, 15000, 'vehicles/732715cb-8658-4bb2-939c-a18b7eb883b1', 1795604112],
            ],
            'Tesla' => [
                ['Model 3', 'Elétricos', 2023, 39900, 22000, 'vehicles/cb9f0a61-911c-4dcd-a8cc-b4d10d1d2e4d', 1795604162],
                ['Model Y', 'SUV', 2023, 45900, 18000, 'vehicles/78a0934b-e85f-42ec-8aac-7a372a8eeac2', 1795604150],
            ],
            'Toyota' => [
                ['Corolla', 'Familiares', 2023, 27900, 19000, 'vehicles/aac1d8a7-fd27-4b56-91e2-2fbfa9f96c6b', 1795604177],
                ['Yaris', 'Citadinos', 2022, 19900, 24000, null, null],
            ],
            'Volkswagen' => [
                ['Golf', 'Familiares', 2023, 29900, 18000, 'vehicles/1163f15c-f98b-4b1d-9d4d-e7343929322e', 1795604209],
                ['Polo', 'Citadinos', 2022, 19900, 25000, 'vehicles/8837fc95-e934-40c6-8da0-5206a0db7c0c', 1795604203],
                ['Tiguan', 'SUV', 2023, 39900, 21000, 'vehicles/a98127c8-fabd-4859-85f6-288b6de82fc7', 1795604223],
            ],
        ];

        $categorias = Categoria::query()->pluck('id', 'nome');
        $cloudName = config('services.cloudinary.cloud_name');
        $descricao = 'Anúncio de demonstração do catálogo NextDrive. Confirme disponibilidade, equipamento e condições com a nossa equipa.';

        foreach ($inventario as $marca => $veiculos) {
            foreach ($veiculos as [$modelo, $nomeCategoria, $ano, $preco, $quilometragem, $imagemPublicId, $imagemVersion]) {
                if (! isset($categorias[$nomeCategoria])) {
                    throw new RuntimeException("A categoria {$nomeCategoria} não existe.");
                }

                $imagemUrl = $imagemPublicId && $cloudName
                    ? "https://res.cloudinary.com/{$cloudName}/image/upload/v{$imagemVersion}/{$imagemPublicId}.jpg"
                    : null;

                Veiculo::firstOrCreate(
                    ['marca' => $marca, 'modelo' => $modelo],
                    [
                        'categoria_id' => $categorias[$nomeCategoria],
                        'ano' => $ano,
                        'preco' => $preco,
                        'quilometragem' => $quilometragem,
                        'descricao' => $descricao,
                        'imagem_url' => $imagemUrl,
                        'imagem_public_id' => $imagemUrl ? $imagemPublicId : null,
                        'vendido' => false,
                    ],
                );
            }
        }
    }
}
