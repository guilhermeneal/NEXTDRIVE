@if(!$veiculo->vendido)
    @auth
        @if(!auth()->user()->isAdmin())
            <div class="vehicle-actions" aria-label="Opções para este veículo">
                <a class="button button-primary" href="{{ route('pedidos.create', ['veiculo' => $veiculo, 'tipo' => 'comprar']) }}">Comprar</a>
                <a class="button button-quiet-dark" href="{{ route('pedidos.create', ['veiculo' => $veiculo, 'tipo' => 'reservar']) }}">Reservar</a>
            </div>
        @endif
    @else
        <div class="vehicle-actions" aria-label="Inicie sessão para pedir este veículo">
            <a class="button button-primary" href="{{ route('pedidos.create', ['veiculo' => $veiculo, 'tipo' => 'comprar']) }}">Entrar para comprar</a>
            <a class="button button-quiet-dark" href="{{ route('pedidos.create', ['veiculo' => $veiculo, 'tipo' => 'reservar']) }}">Entrar para reservar</a>
        </div>
    @endauth
@endif
