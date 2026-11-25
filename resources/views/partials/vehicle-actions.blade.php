<div class="vehicle-actions" aria-label="Opções para este veículo">
    <a class="button button-primary" href="{{ route('contactos.index', ['assunto' => 'Comprar '.$veiculo->marca.' '.$veiculo->modelo, 'mensagem' => 'Tenho interesse em comprar o veículo '.$veiculo->marca.' '.$veiculo->modelo.'.']) }}">Comprar</a>
    <a class="button button-quiet-dark" href="{{ route('contactos.index', ['assunto' => 'Reservar '.$veiculo->marca.' '.$veiculo->modelo, 'mensagem' => 'Gostaria de reservar o veículo '.$veiculo->marca.' '.$veiculo->modelo.'.']) }}">Reservar</a>
</div>
