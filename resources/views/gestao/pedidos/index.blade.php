@extends('layouts.app')

@section('title', 'Pedidos de veículos · Gestão NextDrive')

@section('content')
    <div class="detail-toolbar">
        <a class="detail-back" href="{{ route('conta') }}">← Voltar à conta</a>
        <span class="eyebrow">Área de administração</span>
    </div>

    <section class="page-intro">
        <h1>Pedidos de compra e reserva</h1>
        <p>Consulta os pedidos enviados por utilizadores e atualiza o seu estado.</p>
    </section>

    @include('partials.feedback')

    @if($pedidos->count())
        <div class="management-list">
            @foreach($pedidos as $pedido)
                <article class="management-row request-row">
                    <div>
                        <strong>{{ $pedido->veiculo_nome }}</strong>
                        <span>{{ ucfirst($pedido->tipo) }} · {{ $pedido->utilizador->name }} ({{ $pedido->utilizador->email }})</span>
                        <span>Recebido em {{ $pedido->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <form class="request-status-form" method="POST" action="{{ route('gestao.pedidos.update', $pedido) }}">
                        @csrf
                        @method('PATCH')
                        <label class="form-field">Estado
                            <select class="input" name="estado">
                                @foreach(['pendente' => 'Pendente', 'contactado' => 'Contactado', 'concluido' => 'Concluído', 'recusado' => 'Recusado'] as $valor => $rotulo)
                                    <option value="{{ $valor }}" @selected($pedido->estado === $valor)>{{ $rotulo }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button class="button button-dark" type="submit">Atualizar</button>
                    </form>
                </article>
            @endforeach
        </div>
        <div class="pagination">{{ $pedidos->links('pagination.nextdrive') }}</div>
    @else
        <div class="empty"><strong>Não há pedidos registados.</strong><p>Os pedidos de compra e reserva dos utilizadores aparecerão aqui.</p></div>
    @endif
@endsection
