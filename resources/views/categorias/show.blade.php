@extends('layouts.app')

@section('title', $categoria->nome.' · NextDrive')

@section('content')
    <a class="detail-back" href="{{ route('categorias.index') }}">← Todas as categorias</a>

    @auth
        <div class="management-actions">
            <a class="button button-quiet-dark" href="{{ route('gestao.categorias.edit', $categoria) }}">Editar categoria</a>
            <form method="POST" action="{{ route('gestao.categorias.destroy', $categoria) }}">
                @csrf
                @method('DELETE')
                <button class="button button-danger" type="submit">Eliminar categoria</button>
            </form>
        </div>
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

    @if($categoria->veiculos->count())
        <section class="grid" aria-label="Veículos nesta categoria">
            @foreach($categoria->veiculos as $veiculo)
                <article class="card">
                    <a class="card-link" href="{{ route('veiculos.show', $veiculo) }}">
                        <div class="card-media">
                            @if($veiculo->imagem_url)
                                <img src="{{ $veiculo->imagem_url }}" alt="{{ $veiculo->marca }} {{ $veiculo->modelo }}" loading="lazy">
                            @else
                                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='720' height='440' viewBox='0 0 720 440'%3E%3Crect width='720' height='440' fill='%23e9eee8'/%3E%3Cpath d='M132 276h456l-42-88H234z' fill='%237d9684'/%3E%3Cpath d='m232 188 45-52h151l42 52' fill='%23aebdb0'/%3E%3Ccircle cx='236' cy='286' r='37' fill='%232d4838'/%3E%3Ccircle cx='500' cy='286' r='37' fill='%232d4838'/%3E%3C/svg%3E" alt="Imagem não disponível" loading="lazy">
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
