@if($veiculo->vendido)
    <p class="vehicle-actions-note is-sold-note">Este veículo já foi vendido.</p>
@elseif(auth()->check() && auth()->user()->isAdmin())
    <div class="vehicle-actions" aria-label="Comprar ou reservar este veículo">
        <button class="button button-primary" type="button" disabled title="Apenas utilizadores podem comprar">Comprar</button>
        <button class="button button-quiet-dark" type="button" disabled title="Apenas utilizadores podem reservar">Reservar</button>
    </div>
    <p class="vehicle-actions-note">Apenas contas de utilizador podem comprar ou reservar.</p>
@elseif(auth()->check())
    <div class="vehicle-actions" aria-label="Comprar ou reservar este veículo">
        <a class="button button-primary" href="{{ route('pedidos.create', ['veiculo' => $veiculo, 'tipo' => 'comprar']) }}">Comprar</a>
        <a class="button button-quiet-dark" href="{{ route('pedidos.create', ['veiculo' => $veiculo, 'tipo' => 'reservar']) }}">Reservar</a>
    </div>
@else
    <div class="vehicle-actions" aria-label="Inicie sessão para pedir este veículo">
        <a class="button button-primary" href="{{ route('pedidos.create', ['veiculo' => $veiculo, 'tipo' => 'comprar']) }}">Comprar</a>
        <a class="button button-quiet-dark" href="{{ route('pedidos.create', ['veiculo' => $veiculo, 'tipo' => 'reservar']) }}">Reservar</a>
    </div>
@endif
