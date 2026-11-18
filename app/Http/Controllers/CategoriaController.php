<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::query()->withCount(['veiculos' => fn ($query) => $query->where('vendido', false)])->orderBy('nome')->get();

        return view('categorias.index', compact('categorias'));
    }

    public function show(Categoria $categoria): View
    {
        $categoria->load(['veiculos' => fn ($query) => $query->where('vendido', false)->latest()]);

        return view('categorias.show', compact('categoria'));
    }

    public function adminIndex(): View
    {
        $categorias = Categoria::query()->withCount('veiculos')->orderBy('nome')->paginate(15);

        return view('gestao.categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('gestao.categorias.form', ['categoria' => new Categoria()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $categoria = Categoria::create($this->validarCategoria($request));

        return redirect()->route('gestao.categorias.index')
            ->with('status', "A categoria {$categoria->nome} foi criada.");
    }

    public function edit(Categoria $categoria): View
    {
        return view('gestao.categorias.form', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($this->validarCategoria($request, $categoria));

        return redirect()->route('gestao.categorias.index')
            ->with('status', "A categoria {$categoria->nome} foi atualizada.");
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->veiculos()->exists()) {
            return redirect()->route('gestao.categorias.index')
                ->with('error', 'Não é possível eliminar uma categoria que ainda tem veículos associados.');
        }

        $nome = $categoria->nome;
        $categoria->delete();

        return redirect()->route('gestao.categorias.index')
            ->with('status', "A categoria {$nome} foi eliminada.");
    }

    private function validarCategoria(Request $request, ?Categoria $categoria = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'min:2', 'max:80', Rule::unique('categorias', 'nome')->ignore($categoria)],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ], [
            'nome.required' => 'Indique o nome da categoria.',
            'nome.min' => 'O nome deve ter pelo menos 2 caracteres.',
            'nome.max' => 'O nome não pode ultrapassar 80 caracteres.',
            'nome.unique' => 'Já existe uma categoria com esse nome.',
            'descricao.max' => 'A descrição não pode ultrapassar 1000 caracteres.',
        ]);
    }
}
