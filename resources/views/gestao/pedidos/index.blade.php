@extends('layouts.app')

@section('title', 'Pedidos de veículos · Gestão NextDrive')

@section('content')
    <div class="detail-toolbar">
        <a class="detail-back" href="{{ route('conta') }}"><span aria-hidden="true">←</span> Voltar à conta</a>
        <span class="eyebrow">Área de administração</span>
    </div>

    <section class="page-intro request-page-intro">
        <span class="eyebrow">Gestão do stand</span>
        <h1>Pedidos de veículos</h1>
        <p>Reveja os pedidos dos clientes, atualize o estado e confirme as compras.</p>
    </section>

    @include('partials.feedback')

    <section class="request-summary" aria-label="Resumo dos pedidos">
        <article class="request-stat is-highlighted"><span>Pendentes</span><strong>{{ $resumo['pendentes'] }}</strong><small>Aguardam resposta</small></article>
        <article class="request-stat"><span>Total de pedidos</span><strong>{{ $resumo['total'] }}</strong><small>Todos os estados</small></article>
        <article class="request-stat"><span>Compras</span><strong>{{ $resumo['compras'] }}</strong><small>Pedidos de compra</small></article>
        <article class="request-stat"><span>Reservas</span><strong>{{ $resumo['reservas'] }}</strong><small>Pedidos de reserva</small></article>
    </section>

    <div class="request-list-heading">
        <div>
            <h2>Pedidos recebidos</h2>
            <p>Atualize o estado após contactar o cliente.</p>
        </div>
        <span class="results-count">{{ $pedidos->total() }} {{ $pedidos->total() === 1 ? 'pedido' : 'pedidos' }}</span>
    </div>

    @if($pedidos->count())
        <section class="request-list" aria-label="Pedidos recebidos">
            @foreach($pedidos as $pedido)
                <article class="request-card">
                    <div class="request-card-main">
                        <div class="request-card-title">
                            <h3>{{ $pedido->veiculo_nome }}</h3>
                            <span class="request-type {{ $pedido->tipo === 'comprar' ? 'is-purchase' : 'is-reservation' }}">
                                {{ $pedido->tipo === 'comprar' ? 'Compra' : 'Reserva' }}
                            </span>
                            <span class="request-state is-{{ $pedido->estado }}">{{ ucfirst($pedido->estado) }}</span>
                        </div>
                        <div class="request-card-meta">
                            <div><span>Cliente</span><strong>{{ $pedido->utilizador->name }}</strong><a href="mailto:{{ $pedido->utilizador->email }}">{{ $pedido->utilizador->email }}</a></div>
                            <div><span>Recebido</span><strong>{{ $pedido->created_at->format('d/m/Y') }}</strong><small>{{ $pedido->created_at->format('H:i') }}</small></div>
                            @if($pedido->veiculo)
                                <div><span>Preço anunciado</span><strong>{{ number_format((float) $pedido->veiculo->preco, 2, ',', '.') }} €</strong></div>
                            @endif
                        </div>
                        @if($pedido->veiculo)
                            <a class="request-vehicle-link" href="{{ route('veiculos.show', $pedido->veiculo) }}">Ver anúncio <span aria-hidden="true">↗</span></a>
                        @else
                            <span class="request-vehicle-link is-removed">Anúncio removido do catálogo</span>
                        @endif
                    </div>

                    <form class="request-status-form" method="POST" action="{{ route('gestao.pedidos.update', $pedido) }}">
                        @csrf
                        @method('PATCH')
                        <label class="form-field">Atualizar estado
                            <select class="input" name="estado">
                                @foreach(['pendente' => 'Pendente', 'contactado' => 'Contactado', 'concluido' => 'Concluído', 'recusado' => 'Recusado'] as $valor => $rotulo)
                                    <option value="{{ $valor }}" @selected($pedido->estado === $valor)>{{ $rotulo }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button class="button button-dark" type="submit">Guardar estado</button>
                        <small class="request-status-help">Ao concluir uma compra, o veículo fica indisponível no catálogo.</small>
                    </form>
                </article>
            @endforeach
        </section>
        <div class="pagination">{{ $pedidos->links('pagination.nextdrive') }}</div>
    @else
        <div class="empty request-empty">
            <strong>Ainda não há pedidos.</strong>
            <p>Quando um cliente pedir uma compra ou reserva, o pedido aparecerá aqui para acompanhamento.</p>
        </div>
    @endif
@endsection
