@extends('layouts.app')

@section('title', ucfirst($tipo).' '.$veiculo->marca.' '.$veiculo->modelo.' · NextDrive')

@section('content')
    <a class="detail-back" href="{{ route('veiculos.show', $veiculo) }}">← Voltar ao veículo</a>

    <section class="page-intro">
        <span class="eyebrow">Pedido de {{ $tipo }}</span>
        <h1>{{ $tipo === 'comprar' ? 'Pedir contacto para comprar' : 'Pedir reserva' }}</h1>
        <p>Confirma o pedido para <strong>{{ $veiculo->marca }} {{ $veiculo->modelo }}</strong>. A equipa NextDrive irá contactar-te para dar seguimento. Este pedido não efetua pagamento nem confirma automaticamente a reserva.</p>
    </section>

    @include('partials.feedback')

    <form class="management-form" method="POST" action="{{ route('pedidos.store', $veiculo) }}">
        @csrf
        <input type="hidden" name="tipo" value="{{ $tipo }}">
        <div class="management-actions">
            <button class="button button-primary" type="submit">Confirmar pedido de {{ $tipo }}</button>
            <a class="button button-quiet-dark" href="{{ route('veiculos.show', $veiculo) }}">Cancelar</a>
        </div>
    </form>
@endsection
