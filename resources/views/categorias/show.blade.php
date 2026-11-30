@extends('layouts.app')

@section('title', $categoria->nome.' · NextDrive')

@section('content')
    <a class="detail-back" href="{{ route('categorias.index') }}">← Todas as categorias</a>

    @auth
        @if(auth()->user()->is_admin)
        <div class="management-actions">
            <a class="button button-quiet-dark" href="{{ route('gestao.categorias.edit', $categoria) }}">Editar categoria</a>
            <form method="POST" action="{{ route('gestao.categorias.destroy', $categoria) }}">
                @csrf
                @method('DELETE')
                <button class="button button-danger" type="submit">Eliminar categoria</button>
            </form>
        </div>
    @endif
    @endauth

    <section class="page-intro">
        <span class="eyebrow">Categoria NextDrive</span>
        <h1>{{ $categoria->nome }}</h1>
        @if($categoria->descricao)
            <p>{{ $categoria->descricao }}</p>
        @else
            <p>Descubra os veículos disponíveis nesta categoria.</p>
        @endif
    </section>

    @php
        $veiculoComImagem = $categoria->veiculos->first(fn ($veiculo) => filled($veiculo->imagem_url));
        $imagemCategoria = $categoria->imagem_url ?: $veiculoComImagem?->imagem_url;
        $imagemCategoria ??= $categoria->nome === 'Comerciais'
            ? asset('images/commercial-vehicle-placeholder.svg')
            : asset('images/vehicle-placeholder.svg');
    @endphp
    <img class="category-cover" src="{{ $imagemCategoria }}" alt="Imagem da categoria {{ $categoria->nome }}" loading="lazy">

    @include('partials.spotlight')

    @if($categoria->veiculos->count())
        <section class="grid" aria-label="Veículos nesta categoria">
            @foreach($categoria->veiculos as $veiculo)
                <article class="card {{ $veiculo->vendido ? 'is-unavailable' : '' }}">
                    <a class="card-link" href="{{ route('veiculos.show', $veiculo) }}">
                        <div class="card-media">
                            @if($veiculo->imagem_url)
                                <img src="{{ $veiculo->imagem_url }}" alt="{{ $veiculo->marca }} {{ $veiculo->modelo }}" loading="lazy">
                            @else
                                <img src="{{ asset('images/vehicle-placeholder.svg') }}" alt="Imagem não disponível" loading="lazy">
                            @endif
                            <span class="badge">{{ $categoria->nome }}</span>
                            @if($veiculo->vendido)
                                <span class="badge badge-unavailable">Indisponível</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <h2 class="card-title">{{ $veiculo->marca }} {{ $veiculo->modelo }}</h2>
                            <p class="card-meta">{{ $veiculo->ano }} <span aria-hidden="true">·</span> {{ number_format($veiculo->quilometragem, 0, ',', '.') }} km</p>
                            <div class="card-bottom">
                                <span class="price">{{ number_format((float) $veiculo->preco, 2, ',', '.') }} €</span>
                                <span class="card-arrow" aria-hidden="true">↗</span>
                            </div>
                        </div>
                    </a>
                    @include('partials.vehicle-actions', ['veiculo' => $veiculo])
                </article>
            @endforeach
        </section>
    @else
        <div class="empty">
            <strong>Sem veículos nesta categoria, por enquanto.</strong>
            <p>Veja todas as opções disponíveis no inventário NextDrive.</p>
            <a class="button button-dark" href="{{ route('veiculos.index') }}">Ver inventário <span aria-hidden="true">↗</span></a>
        </div>
    @endif
@endsection
