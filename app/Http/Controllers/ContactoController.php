<?php

namespace App\Http\Controllers;

use App\Models\MensagemContacto;
use App\Models\Veiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactoController extends Controller
{
    public function index(): View
    {
        $destaque = Veiculo::destaqueAleatorio();

        return view('contactos.index', compact('destaque'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'assunto' => ['required', 'string', 'min:3', 'max:150'],
            'mensagem' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'nome.required' => 'Indica o teu nome.',
            'nome.min' => 'O nome deve ter pelo menos 2 caracteres.',
            'email.required' => 'Indica o teu email.',
            'email.email' => 'Indica um endereço de email válido.',
            'assunto.required' => 'Indica o assunto da mensagem.',
            'mensagem.required' => 'Escreve a tua mensagem.',
            'mensagem.min' => 'A mensagem deve ter pelo menos 10 caracteres.',
        ]);

        MensagemContacto::create($dados);

        return to_route('contactos.index')->with('status', 'A tua mensagem foi guardada. A equipa NextDrive irá consultá-la.');
    }

    public function adminIndex(): View
    {
        $mensagens = MensagemContacto::query()->latest()->paginate(15);

        return view('gestao.contactos.index', compact('mensagens'));
    }
}
