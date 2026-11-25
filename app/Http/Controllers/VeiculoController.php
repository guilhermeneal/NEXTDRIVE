<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Veiculo;
use App\Services\CloudinaryImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VeiculoController extends Controller
{
    public function index(Request $request): View
    {
        $ordenacao = $request->query('ordenar', 'recentes');
        $colunasOrdenaveis = [
            'preco_asc' => ['preco', 'asc'],
            'preco_desc' => ['preco', 'desc'],
            'ano_desc' => ['ano', 'desc'],
            'ano_asc' => ['ano', 'asc'],
        ];
        [$coluna, $direcao] = $colunasOrdenaveis[$ordenacao] ?? ['created_at', 'desc'];

        $veiculos = Veiculo::query()
            ->with('categoria')
            ->disponivel()
            ->when($request->filled('pesquisa'), function ($query) use ($request) {
                $termo = trim((string) $request->query('pesquisa'));
                $query->where(function ($subquery) use ($termo) {
                    $subquery->where('marca', 'like', "%{$termo}%")
                        ->orWhere('modelo', 'like', "%{$termo}%")
                        ->orWhere('descricao', 'like', "%{$termo}%");
                });
            })
            ->when($request->filled('categoria'), fn ($query) => $query->where('categoria_id', $request->integer('categoria')))
            ->orderBy($coluna, $direcao)
            ->paginate(9)
            ->withQueryString();

        $categorias = Categoria::query()->orderBy('nome')->get();
        $destaque = Veiculo::destaqueAleatorio();

        return view('veiculos.index', compact('veiculos', 'categorias', 'destaque', 'ordenacao'));
    }

    public function show(Veiculo $veiculo): View
    {
        $veiculo->load('categoria');
        $destaque = Veiculo::destaqueAleatorio();

        return view('veiculos.show', compact('veiculo', 'destaque'));
    }

    public function adminIndex(): View
    {
        $veiculos = Veiculo::query()->with('categoria')->latest()->paginate(15);

        return view('gestao.veiculos.index', compact('veiculos'));
    }

    public function create(): View
    {
        $veiculo = new Veiculo;
        $categorias = Categoria::query()->orderBy('nome')->get();
        $marcas = config('veiculos.marcas');

        return view('gestao.veiculos.form', compact('veiculo', 'categorias', 'marcas'));
    }

    public function store(Request $request, CloudinaryImageService $cloudinary): RedirectResponse
    {
        $dados = $this->validarVeiculo($request);

        if ($request->hasFile('imagem')) {
            try {
                $dados = [...$dados, ...$cloudinary->upload($request->file('imagem'), 'nextdrive/veiculos')];
            } catch (\RuntimeException $exception) {
                return back()->withErrors(['imagem' => $exception->getMessage()])->withInput();
            }
        }

        $dados['vendido'] = $request->boolean('vendido');
        $veiculo = Veiculo::create($dados);

        return redirect()->route('gestao.veiculos.index')
            ->with('status', "O anúncio {$veiculo->marca} {$veiculo->modelo} foi criado.");
    }

    public function edit(Veiculo $veiculo): View
    {
        $categorias = Categoria::query()->orderBy('nome')->get();
        $marcas = collect(config('veiculos.marcas'))
            ->push($veiculo->marca)
            ->unique()
            ->sort()
            ->values();

        return view('gestao.veiculos.form', compact('veiculo', 'categorias', 'marcas'));
    }

    public function update(Request $request, Veiculo $veiculo, CloudinaryImageService $cloudinary): RedirectResponse
    {
        $dados = $this->validarVeiculo($request, $veiculo);

        if ($request->hasFile('imagem')) {
            try {
                $novaImagem = $cloudinary->upload($request->file('imagem'), 'nextdrive/veiculos');
            } catch (\RuntimeException $exception) {
                return back()->withErrors(['imagem' => $exception->getMessage()])->withInput();
            }

            $imagemAnterior = $veiculo->imagem_public_id;
            $dados = [...$dados, ...$novaImagem];
        }

        $dados['vendido'] = $request->boolean('vendido');
        $veiculo->update($dados);

        if (isset($imagemAnterior)) {
            $cloudinary->delete($imagemAnterior);
        }

        return redirect()->route('gestao.veiculos.index')
            ->with('status', "O anúncio {$veiculo->marca} {$veiculo->modelo} foi atualizado.");
    }

    public function destroy(Veiculo $veiculo, CloudinaryImageService $cloudinary): RedirectResponse
    {
        $nome = "{$veiculo->marca} {$veiculo->modelo}";
        $imagem = $veiculo->imagem_public_id;
        $veiculo->delete();
        $cloudinary->delete($imagem);

        return redirect()->route('gestao.veiculos.index')
            ->with('status', "O anúncio {$nome} foi eliminado.");
    }

    private function validarVeiculo(Request $request, ?Veiculo $veiculo = null): array
    {
        $anoMaximo = (int) now()->format('Y') + 1;
        $marcasPermitidas = config('veiculos.marcas');

        if ($veiculo?->marca && ! in_array($veiculo->marca, $marcasPermitidas, true)) {
            $marcasPermitidas[] = $veiculo->marca;
        }

        return $request->validate([
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'marca' => ['required', 'string', 'max:80', Rule::in($marcasPermitidas)],
            'modelo' => ['required', 'string', 'min:1', 'max:120'],
            'ano' => ['required', 'integer', 'between:1900,'.$anoMaximo],
            'preco' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'quilometragem' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'descricao' => ['required', 'string', 'min:20', 'max:5000'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'vendido' => ['sometimes', 'boolean'],
        ], [
            'categoria_id.required' => 'Selecione uma categoria.',
            'marca.in' => 'Selecione uma marca da lista.',
            'categoria_id.exists' => 'A categoria selecionada já não existe.',
            'marca.required' => 'Indique a marca do veículo.',
            'marca.min' => 'A marca deve ter pelo menos 2 caracteres.',
            'marca.max' => 'A marca não pode ultrapassar 80 caracteres.',
            'modelo.required' => 'Indique o modelo do veículo.',
            'modelo.max' => 'O modelo não pode ultrapassar 120 caracteres.',
            'ano.required' => 'Indique o ano do veículo.',
            'ano.between' => "O ano deve estar entre 1900 e {$anoMaximo}.",
            'preco.required' => 'Indique o preço do veículo.',
            'preco.numeric' => 'O preço deve ser um valor numérico.',
            'preco.min' => 'O preço não pode ser negativo.',
            'quilometragem.required' => 'Indique a quilometragem.',
            'quilometragem.integer' => 'A quilometragem deve ser um número inteiro.',
            'quilometragem.min' => 'A quilometragem não pode ser negativa.',
            'descricao.required' => 'Escreva uma descrição do veículo.',
            'descricao.min' => 'A descrição deve ter pelo menos 20 caracteres.',
            'imagem.image' => 'O ficheiro selecionado tem de ser uma imagem.',
            'imagem.mimes' => 'A imagem deve estar no formato JPG, PNG ou WebP.',
            'imagem.max' => 'A imagem não pode ultrapassar 5 MB.',
        ]);
    }
}
