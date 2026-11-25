@extends('layouts.app')

@section('title', $veiculo->marca.' '.$veiculo->modelo.' · NextDrive')

@section('content')
    <div class="detail-toolbar">
        <a class="detail-back" href="{{ route('veiculos.index') }}">
            <span aria-hidden="true">←</span> Voltar ao inventário
        </a>

        @auth
            @if(auth()->user()->is_admin)
                <div class="management-actions compact">
                    <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.edit', $veiculo) }}">Editar anúncio</a>
                    <form method="POST" action="{{ route('gestao.veiculos.destroy', $veiculo) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button button-danger" type="submit">Eliminar anúncio</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>

    @include('partials.spotlight')

    <article class="detail">
        <div class="detail-media">
            @if($veiculo->imagem_url)
                <img src="{{ $veiculo->imagem_url }}" alt="{{ $veiculo->marca }} {{ $veiculo->modelo }}">
            @else
                <img src="{{ asset('images/vehicle-placeholder.svg') }}" alt="Imagem não disponível">
            @endif
            <span class="detail-image-caption">NextDrive <span aria-hidden="true">·</span> {{ $veiculo->categoria->nome }}</span>
        </div>

        <div class="detail-content">
            <div class="detail-heading">
                <span class="badge">{{ $veiculo->categoria->nome }}</span>
                <span class="detail-status {{ $veiculo->vendido ? 'is-sold' : '' }}">
                    <span aria-hidden="true"></span>{{ $veiculo->vendido ? 'Vendido' : 'Disponível' }}
                </span>
            </div>

            <p class="detail-kicker">Anúncio NextDrive</p>
            <h1>{{ $veiculo->marca }} <span>{{ $veiculo->modelo }}</span></h1>

            <div class="detail-price-block">
                <span class="detail-label">Preço</span>
                <p class="price">{{ number_format((float) $veiculo->preco, 2, ',', '.') }} €</p>
            </div>

            <div class="detail-specs" aria-label="Características do veículo">
                <div class="detail-spec">
                    <span class="detail-label">Ano</span>
                    <strong>{{ $veiculo->ano }}</strong>
                </div>
                <div class="detail-spec">
                    <span class="detail-label">Quilometragem</span>
                    <strong>{{ number_format($veiculo->quilometragem, 0, ',', '.') }} km</strong>
                </div>
            </div>

            @if($veiculo->descricao)
                <section class="detail-description-block">
                    <h2>Sobre este veículo</h2>
                    <p class="detail-description">{{ $veiculo->descricao }}</p>
                </section>
            @endif

            @include('partials.vehicle-actions', ['veiculo' => $veiculo])
            @if($veiculo->vendido)
                <p class="detail-contact-note">Este veículo já foi vendido.</p>
            @elseif(auth()->check() && auth()->user()->isAdmin())
                <p class="detail-contact-note">Os administradores gerem o inventário e não podem comprar ou reservar veículos.</p>
            @else
                <p class="detail-contact-note">O pedido fica associado à tua conta e pode ser acompanhado na área pessoal.</p>
            @endif
        </div>
    </article>
@endsection
