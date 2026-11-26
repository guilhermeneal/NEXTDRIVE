<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Veiculo;
use App\Services\CloudinaryImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::query()
            ->withCount('veiculos')
            ->with(['veiculos' => fn ($query) => $query
                ->whereNotNull('imagem_url')
                ->where('imagem_url', '!=', '')
                ->orderBy('vendido')
                ->orderByDesc('created_at')
                ->limit(1)])
            ->orderBy('nome')
            ->get();
        $destaque = Veiculo::destaqueAleatorio();

        return view('categorias.index', compact('categorias', 'destaque'));
    }

    public function show(Categoria $categoria): View
    {
        $categoria->load(['veiculos' => fn ($query) => $query->latest()]);
        $destaque = Veiculo::destaqueAleatorio();

        return view('categorias.show', compact('categoria', 'destaque'));
    }

    public function adminIndex(): View
    {
        $categorias = Categoria::query()->withCount('veiculos')->orderBy('nome')->paginate(15);

        return view('gestao.categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('gestao.categorias.form', ['categoria' => new Categoria]);
    }

    public function store(Request $request, CloudinaryImageService $cloudinary): RedirectResponse
    {
        $dados = $this->validarCategoria($request);

        if ($request->hasFile('imagem')) {
            try {
                $dados = [...$dados, ...$cloudinary->upload($request->file('imagem'), 'nextdrive/categorias')];
            } catch (\RuntimeException $exception) {
                return back()->withErrors(['imagem' => $exception->getMessage()])->withInput();
            }
        }

        $categoria = Categoria::create($dados);

        return redirect()->route('gestao.categorias.index')
            ->with('status', "A categoria {$categoria->nome} foi criada.");
    }

    public function edit(Categoria $categoria): View
    {
        return view('gestao.categorias.form', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria, CloudinaryImageService $cloudinary): RedirectResponse
    {
        $dados = $this->validarCategoria($request, $categoria);

        if ($request->hasFile('imagem')) {
            try {
                $novaImagem = $cloudinary->upload($request->file('imagem'), 'nextdrive/categorias');
            } catch (\RuntimeException $exception) {
                return back()->withErrors(['imagem' => $exception->getMessage()])->withInput();
            }

            $imagemAnterior = $categoria->imagem_public_id;
            $dados = [...$dados, ...$novaImagem];
        }

        $categoria->update($dados);

        if (isset($imagemAnterior)) {
            $cloudinary->delete($imagemAnterior);
        }

        return redirect()->route('gestao.categorias.index')
            ->with('status', "A categoria {$categoria->nome} foi atualizada.");
    }

    public function destroy(Categoria $categoria, CloudinaryImageService $cloudinary): RedirectResponse
    {
        if ($categoria->veiculos()->exists()) {
            return redirect()->route('gestao.categorias.index')
                ->with('error', 'Não é possível eliminar uma categoria que ainda tem veículos associados.');
        }

        $nome = $categoria->nome;
        $imagem = $categoria->imagem_public_id;
        $categoria->delete();
        $cloudinary->delete($imagem);

        return redirect()->route('gestao.categorias.index')
            ->with('status', "A categoria {$nome} foi eliminada.");
    }

    private function validarCategoria(Request $request, ?Categoria $categoria = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'min:2', 'max:80', Rule::unique('categorias', 'nome')->ignore($categoria)],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nome.required' => 'Indique o nome da categoria.',
            'nome.min' => 'O nome deve ter pelo menos 2 caracteres.',
            'nome.max' => 'O nome não pode ultrapassar 80 caracteres.',
            'nome.unique' => 'Já existe uma categoria com esse nome.',
            'descricao.max' => 'A descricao nao pode ultrapassar 1000 caracteres.',
            'imagem.image' => 'O ficheiro selecionado tem de ser uma imagem.',
            'imagem.mimes' => 'A imagem deve estar no formato JPG, PNG ou WebP.',
            'imagem.max' => 'A imagem não pode ultrapassar 5 MB.',
        ]);
    }
}
