<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $pedidos = $user->isAdmin()
            ? collect()
            : $user->pedidosVeiculos()->with('veiculo')->latest()->paginate(10);

        return view('auth.account', compact('user', 'pedidos'));
    }
}
