<?php

namespace App\Http\Controllers;

use App\Models\PedidoVeiculo;
use App\Models\Veiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class PedidoVeiculoController extends Controller
{
    public function create(Request $request, Veiculo $veiculo): View
    {
        abort_unless($request->user()->isAdmin() === false, 403, 'Administradores não podem comprar nem reservar veículos.');
        abort_if($veiculo->vendido, 404);

        $dados = $request->validate([
            'tipo' => ['required', Rule::in(['comprar', 'reservar'])],
        ]);

        return view('pedidos.create', [
            'veiculo' => $veiculo,
            'tipo' => $dados['tipo'],
        ]);
    }

    public function store(Request $request, Veiculo $veiculo): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() === false, 403, 'Administradores não podem comprar nem reservar veículos.');
        abort_if($veiculo->vendido, 404);

        $dados = $request->validate([
            'tipo' => ['required', Rule::in(['comprar', 'reservar'])],
        ]);

        PedidoVeiculo::create([
            'user_id' => $request->user()->id,
            'veiculo_id' => $veiculo->id,
            'veiculo_nome' => $veiculo->marca.' '.$veiculo->modelo,
            'tipo' => $dados['tipo'],
            'estado' => 'pendente',
        ]);

        return to_route('conta')->with('status', 'O teu pedido foi registado. A equipa NextDrive irá entrar em contacto.');
    }
}
