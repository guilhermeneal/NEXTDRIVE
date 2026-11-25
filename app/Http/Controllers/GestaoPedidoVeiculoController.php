<?php

namespace App\Http\Controllers;

use App\Models\PedidoVeiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GestaoPedidoVeiculoController extends Controller
{
    public function index(): View
    {
        $pedidos = PedidoVeiculo::query()
            ->with(['utilizador', 'veiculo'])
            ->latest()
            ->paginate(15);

        $resumo = [
            'total' => PedidoVeiculo::query()->count(),
            'pendentes' => PedidoVeiculo::query()->where('estado', 'pendente')->count(),
            'compras' => PedidoVeiculo::query()->where('tipo', 'comprar')->count(),
            'reservas' => PedidoVeiculo::query()->where('tipo', 'reservar')->count(),
        ];

        return view('gestao.pedidos.index', compact('pedidos', 'resumo'));
    }

    public function update(Request $request, PedidoVeiculo $pedido): RedirectResponse
    {
        $dados = $request->validate([
            'estado' => ['required', Rule::in(['pendente', 'contactado', 'concluido', 'recusado'])],
        ]);

        if (
            $dados['estado'] === 'concluido'
            && $pedido->tipo === 'comprar'
            && $pedido->veiculo?->vendido
            && $pedido->estado !== 'concluido'
        ) {
            return back()->with('error', 'Este veículo já foi vendido e não pode concluir outro pedido de compra.');
        }

        $pedido->update($dados);

        if ($dados['estado'] === 'concluido' && $pedido->tipo === 'comprar' && $pedido->veiculo) {
            $pedido->veiculo->update(['vendido' => true]);
        }

        return to_route('gestao.pedidos.index')->with('status', 'O estado do pedido foi atualizado.');
    }
}
