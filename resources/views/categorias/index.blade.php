@extends('layouts.app')

@section('title', 'Categorias · NextDrive')

@section('content')
    <section class="page-intro">
        <span class="eyebrow">Escolha o seu estilo</span>
        <h1>Um veículo para cada caminho.</h1>
        <p>Explore as categorias da NextDrive e encontre o tipo de veículo que combina com os seus planos.</p>
    </section>

    @include('partials.spotlight')

    <section class="grid" aria-label="Categorias de veículos">
        @forelse($categorias as $categoria)
            <article class="card category-card">
                @php($veiculoImagem = $categoria->veiculos->first()?->imagem_url)
                @php($imagemCategoria = $veiculoImagem ?: ($categoria->imagem_url ?: ($categoria->nome === 'Comerciais' ? asset('images/commercial-vehicle-placeholder.svg') : asset('images/vehicle-placeholder.svg'))))
                <div class="card-media category-card-media">
                    <img src="{{ $imagemCategoria }}" alt="{{ $veiculoImagem ? 'Veículo da categoria '.$categoria->nome : 'Ilustração de veículo para '.$categoria->nome }}" loading="lazy">
                    <span class="badge">{{ $categoria->nome }}</span>
                </div>
                <div class="category-card-content">
                    <span class="badge">{{ $categoria->veiculos_count }} {{ $categoria->veiculos_count === 1 ? 'anúncio' : 'anúncios' }}</span>
                    <h2><a href="{{ route('categorias.show', $categoria) }}">{{ $categoria->nome }}</a></h2>
                    <p>{{ $categoria->descricao ?: 'Descubra os veículos disponíveis nesta categoria.' }}</p>
                </div>
                <a class="button button-dark" href="{{ route('categorias.show', $categoria) }}">Explorar categoria <span aria-hidden="true">↗</span></a>
            </article>
        @empty
            <div class="empty">
                <strong>As categorias estão a caminho.</strong>
                <p>Estamos a preparar a seleção de veículos da NextDrive. Volte em breve.</p>
            </div>
        @endforelse
    </section>

    @auth
        @if(auth()->user()->is_admin)
        <div class="management-actions">
            <a class="button button-quiet-dark" href="{{ route('gestao.categorias.index') }}">Gerir categorias</a>
            <a class="button button-quiet-dark" href="{{ route('gestao.categorias.create') }}">Adicionar categoria</a>
        </div>
    @endif
    @endauth
@endsection
