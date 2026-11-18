<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Indique o seu nome.',
            'name.min' => 'O nome deve ter pelo menos 2 caracteres.',
            'email.required' => 'Indique o seu email.',
            'email.email' => 'Indique um endereço de email válido.',
            'email.unique' => 'Já existe uma conta com este email.',
            'password.required' => 'Indique uma palavra-passe.',
            'password.min' => 'A palavra-passe deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da palavra-passe não coincide.',
        ]);

        $user = User::create($dados);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('conta')->with('status', 'A sua conta foi criada.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Indique o seu email.',
            'email.email' => 'Indique um endereço de email válido.',
            'password.required' => 'Indique a sua palavra-passe.',
        ]);

        if (! Auth::attempt($credenciais, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Os dados de acesso não estão corretos.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('conta'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('veiculos.index')->with('status', 'Terminou a sessão.');
    }

    public function account(Request $request): View
    {
        return view('auth.account', ['user' => $request->user()]);
    }
}
