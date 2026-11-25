@extends('layouts.app')

@section('title', 'A minha conta · NextDrive')

@section('content')
<section class="account-page">
    @include('partials.feedback')

    <div class="account-panel">
        <div class="account-topline">
            <span class="eyebrow">{{ $user->is_admin ? 'Painel de controlo' : 'A minha conta' }}</span>
            <span class="account-status"><span></span>Sessão ativa</span>
        </div>

        <div class="account-identity">
            <div class="account-avatar" aria-hidden="true">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div class="account-copy">
                <h1>Olá, {{ $user->name }}</h1>
                <p>{{ $user->is_admin ? 'Bem-vindo à área de administração da NextDrive.' : 'Bem-vindo à sua área pessoal NextDrive.' }}</p>
            </div>
        </div>

        <div class="account-details">
            <div class="account-detail">
                <span>Email da conta</span>
                <strong>{{ $user->email }}</strong>
            </div>
            <div class="account-detail">
                <span>Nível de acesso</span>
                <strong>{{ $user->is_admin ? 'Administrador' : 'Utilizador' }}</strong>
            </div>
        </div>

        @if($user->is_admin)
            <div class="account-section-heading">
                <div>
                    <span class="eyebrow">Acesso rápido</span>
                    <h2>Gestão do stand</h2>
                </div>
                <p>Administre o inventário NextDrive.</p>
            </div>

            <div class="account-shortcuts">
                <a class="account-shortcut" href="{{ route('gestao.veiculos.index') }}">
                    <span class="shortcut-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m5 11 1.4-4.3A2.4 2.4 0 0 1 8.7 5h6.6a2.4 2.4 0 0 1 2.3 1.7L19 11"/><path d="M3.5 11h17v6h-17zM6 17v2m12-2v2M7 14h.01M17 14h.01"/></svg></span>
                    <span class="shortcut-copy"><strong>Veículos</strong><small>Gerir anúncios e inventário</small></span>
                    <span class="shortcut-arrow" aria-hidden="true">&#8599;</span>
                </a>
                <a class="account-shortcut" href="{{ route('gestao.categorias.index') }}">
                    <span class="shortcut-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/></svg></span>
                    <span class="shortcut-copy"><strong>Categorias</strong><small>Organizar tipos de veículos</small></span>
                    <span class="shortcut-arrow" aria-hidden="true">&#8599;</span>
                </a>
                <a class="account-shortcut" href="{{ route('gestao.contactos.index') }}">
                    <span class="shortcut-icon" aria-hidden="true">✉</span>
                    <span class="shortcut-copy"><strong>Mensagens</strong><small>Consultar mensagens de contacto</small></span>
                    <span class="shortcut-arrow" aria-hidden="true">&#8599;</span>
                </a>
                <a class="account-shortcut" href="{{ route('gestao.pedidos.index') }}">
                    <span class="shortcut-icon" aria-hidden="true">&#8599;</span>
                    <span class="shortcut-copy"><strong>Pedidos de veículos</strong><small>Rever compras e reservas solicitadas</small></span>
                    <span class="shortcut-arrow" aria-hidden="true">&#8599;</span>
                </a>
            </div>
        @else
            <div class="account-section-heading">
                <div>
                    <span class="eyebrow">Acompanhamento</span>
                    <h2>Os meus pedidos</h2>
                </div>
                <p>Consulta o estado dos teus pedidos de compra e reserva.</p>
            </div>

            @if($pedidos->count())
                <div class="management-list account-request-list">
                    @foreach($pedidos as $pedido)
                        <article class="management-row">
                            <div>
                                <strong>{{ $pedido->veiculo_nome }}</strong>
                                <span>{{ $pedido->tipo === 'comprar' ? 'Pedido de compra' : 'Pedido de reserva' }} · {{ ucfirst($pedido->estado) }}</span>
                                <span>{{ $pedido->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @if($pedido->veiculo)
                                <a class="button button-quiet-dark" href="{{ route('veiculos.show', $pedido->veiculo) }}">Ver veículo</a>
                            @endif
                        </article>
                    @endforeach
                </div>
                <div class="pagination">{{ $pedidos->links('pagination.nextdrive') }}</div>
            @else
                <div class="empty account-empty"><strong>Ainda não tens pedidos.</strong><p>Quando pedires uma compra ou reserva, poderás acompanhar aqui o respetivo estado.</p><a class="button button-dark" href="{{ route('veiculos.index') }}">Explorar veículos</a></div>
            @endif
        @endif

        <div class="account-footer">
            <span>{{ $user->is_admin ? 'Acesso de administrador confirmado' : 'A sua conta está ativa' }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="account-logout-button" type="submit">Terminar sessão <span aria-hidden="true">→</span></button>
            </form>
        </div>
    </div>
</section>
@endsection
