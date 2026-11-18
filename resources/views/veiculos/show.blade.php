@extends('layouts.app')

@section('title', $veiculo->marca.' '.$veiculo->modelo.' · NextDrive')

@section('content')
    <a class="detail-back" href="{{ route('veiculos.index') }}">← Voltar ao inventário</a>

    @auth
        <div class="management-actions">
            <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.edit', $veiculo) }}">Editar anúncio</a>
            <form method="POST" action="{{ route('gestao.veiculos.destroy', $veiculo) }}">
                @csrf
                @method('DELETE')
                <button class="button button-danger" type="submit">Eliminar anúncio</button>
            </form>
        </div>
    @endauth

    <article class="detail">
        <div class="detail-media">
            @if($veiculo->imagem_url)
                <img src="{{ $veiculo->imagem_url }}" alt="{{ $veiculo->marca }} {{ $veiculo->modelo }}">
            @else
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='900' height='650' viewBox='0 0 900 650'%3E%3Crect width='900' height='650' fill='%23e9eee8'/%3E%3Cpath d='M138 402h624l-58-122H278z' fill='%237d9684'/%3E%3Cpath d='m276 280 60-73h204l57 73' fill='%23aebdb0'/%3E%3Ccircle cx='281' cy='417' r='53' fill='%232d4838'/%3E%3Ccircle cx='642' cy='417' r='53' fill='%232d4838'/%3E%3C/svg%3E" alt="Imagem não disponível">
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
