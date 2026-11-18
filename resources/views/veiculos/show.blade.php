@extends('layouts.app')

@section('title', $veiculo->marca.' '.$veiculo->modelo.' · NextDrive')

@section('content')
    <a class="detail-back" href="{{ route('veiculos.index') }}">← Voltar ao inventário</a>

    @auth
        @if(auth()->user()->is_admin)
        <div class="management-actions">
            <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.edit', $veiculo) }}">Editar anúncio</a>
            <form method="POST" action="{{ route('gestao.veiculos.destroy', $veiculo) }}">
                @csrf
                @method('DELETE')
                <button class="button button-danger" type="submit">Eliminar anúncio</button>
            </form>
        </div>
    @endif
    @endauth

    <article class="detail">
        <div class="detail-media">
            @if($veiculo->imagem_url)
                <img src="{{ $veiculo->imagem_url }}" alt="{{ $veiculo->marca }} {{ $veiculo->modelo }}">
            @else
                <img src="{{ asset('images/vehicle-placeholder.svg') }}" alt="Imagem não disponível">
            @endif
        </div>
        <div class="detail-content">
            <span class="badge">{{ $veiculo->categoria->nome }}</span>
            <h1>{{ $veiculo->marca }} {{ $veiculo->modelo }}</h1>
            <p class="price">{{ number_format((float) $veiculo->preco, 2, ',', '.') }} €</p>
            <div class="detail-specs">
                <span class="spec">{{ $veiculo->ano }}</span>
                <span class="spec">{{ number_format($veiculo->quilometragem, 0, ',', '.') }} km</span>
            </div>
            <p class="detail-description">{{ $veiculo->descricao }}</p>
            <div class="contact-card">Quer saber mais sobre este veículo? <a href="mailto:contacto@nextdrive.pt">Fale com a equipa NextDrive</a>.</div>
        </div>
    </article>
@endsection
