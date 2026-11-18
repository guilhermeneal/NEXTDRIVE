@extends('layouts.app')

@section('title', 'Veículos selecionados · NextDrive')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow">O stand para seguir em frente</span>
            <h1>O próximo caminho começa com o <span>veículo certo.</span></h1>
            <p class="muted">Descubra carros, motas e comerciais selecionados para acompanhar os seus próximos planos.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="#inventario">Explorar veículos <span aria-hidden="true">↓</span></a>
                <a class="button button-quiet" href="{{ route('categorias.index') }}">Ver categorias</a>
            </div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <svg class="hero-car" viewBox="0 0 520 280" fill="none">
                <path d="m71 177 22-55c5-12 16-20 29-22l59-10 43-45c10-10 23-15 37-15h88c15 0 28 7 37 19l36 48 48 12c16 4 27 17 29 33l5 35v25c0 11-9 20-20 20h-17a42 42 0 0 0-83 0H180a42 42 0 0 0-83 0H81c-11 0-20-9-20-20v-16c0-4 4-8 10-9Z" fill="url(#carPaint)" stroke="#f5dcde" stroke-width="4" stroke-linejoin="round"/>
                <path d="m192 91 42-43c7-7 16-11 26-11h83c10 0 19 5 25 13l31 41H192Z" fill="#66141d" stroke="#f2d4d6" stroke-width="3" stroke-linejoin="round"/>
                <path d="m249 43-4 46m87-52 27 52" stroke="#f04452" stroke-width="3"/>
                <path d="M98 137h44m242 0h54" stroke="#f04452" stroke-width="7" stroke-linecap="round"/>
                <circle cx="139" cy="204" r="30" fill="#1b1112" stroke="#f04452" stroke-width="5"/><circle cx="139" cy="204" r="11" fill="#e9dedf"/>
                <circle cx="377" cy="204" r="30" fill="#1b1112" stroke="#f04452" stroke-width="5"/><circle cx="377" cy="204" r="11" fill="#e9dedf"/>
                <path d="M62 237h402" stroke="#ba8b8f" stroke-opacity=".5" stroke-width="3" stroke-linecap="round"/>
                <defs><linearGradient id="carPaint" x1="61" x2="495" y1="68" y2="221" gradientUnits="userSpaceOnUse"><stop stop-color="#a52a34"/><stop offset="1" stop-color="#78151f"/></linearGradient></defs>
            </svg>
            <div class="hero-note">Escolhas que fazem sentido<strong>Descubra a NextDrive</strong></div>
        </div>
    </section>

    @if($destaque)
        <a class="spotlight" href="{{ route('veiculos.show', $destaque) }}">
            <div>
                <span class="badge">Destaque do momento</span>
                <h2>{{ $destaque->marca }} {{ $destaque->modelo }}</h2>
                <p class="muted">{{ $destaque->categoria->nome }} · {{ $destaque->ano }} · {{ number_format($destaque->quilometragem, 0, ',', '.') }} km</p>
            </div>
            <strong class="price">{{ number_format((float) $destaque->preco, 2, ',', '.') }} €</strong>
        </a>
    @endif

    <section class="catalog" id="inventario">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Inventário</span>
                <h2>Encontre o seu próximo veículo</h2>
            </div>
            <span class="results-count">{{ $veiculos->total() }} {{ $veiculos->total() === 1 ? 'anúncio disponível' : 'anúncios disponíveis' }}</span>
        </div>

        @auth
            <div class="management-actions">
                <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.index') }}">Gerir anúncios</a>
                <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.create') }}">Adicionar veículo</a>
            </div>
        @endauth

        <form class="filters" method="GET" action="{{ route('veiculos.index') }}">
            <input class="input search" type="search" name="pesquisa" value="{{ request('pesquisa') }}" placeholder="Marca, modelo ou descrição" aria-label="Pesquisar veículos">
            <select class="input" name="categoria" aria-label="Filtrar por categoria">
                <option value="">Todas as categorias</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(request('categoria') == $categoria->id)>{{ $categoria->nome }}</option>
                @endforeach
            </select>
            <select class="input" name="ordenar" aria-label="Ordenar anúncios">
                <option value="recentes" @selected($ordenacao === 'recentes')>Mais recentes</option>
                <option value="preco_asc" @selected($ordenacao === 'preco_asc')>Preço crescente</option>
                <option value="preco_desc" @selected($ordenacao === 'preco_desc')>Preço decrescente</option>
                <option value="ano_desc" @selected($ordenacao === 'ano_desc')>Ano mais recente</option>
                <option value="ano_asc" @selected($ordenacao === 'ano_asc')>Ano mais antigo</option>
            </select>
            <button class="button button-dark" type="submit">Pesquisar <span aria-hidden="true">↗</span></button>
        </form>

        @if($veiculos->count())
            <section class="grid" aria-label="Lista de veículos">
                @foreach($veiculos as $veiculo)
                    <article class="card">
                        <a class="card-link" href="{{ route('veiculos.show', $veiculo) }}">
                            <div class="card-media">
                                @if($veiculo->imagem_url)
                                    <img src="{{ $veiculo->imagem_url }}" alt="{{ $veiculo->marca }} {{ $veiculo->modelo }}" loading="lazy">
                                @else
                                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='720' height='440' viewBox='0 0 720 440'%3E%3Crect width='720' height='440' fill='%23e9eee8'/%3E%3Cpath d='M132 276h456l-42-88H234z' fill='%237d9684'/%3E%3Cpath d='m232 188 45-52h151l42 52' fill='%23aebdb0'/%3E%3Ccircle cx='236' cy='286' r='37' fill='%232d4838'/%3E%3Ccircle cx='500' cy='286' r='37' fill='%232d4838'/%3E%3C/svg%3E" alt="Imagem não disponível" loading="lazy">
                                @endif
                                <span class="badge">{{ $veiculo->categoria->nome }}</span>
                            </div>
                            <div class="card-body">
                                <h3 class="card-title">{{ $veiculo->marca }} {{ $veiculo->modelo }}</h3>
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
            <div class="pagination">{{ $veiculos->links() }}</div>
        @else
            <div class="empty">
                <strong>Ainda não há veículos no inventário.</strong>
                <p>Os novos veículos da NextDrive vão aparecer aqui. Volte em breve ou experimente outra pesquisa.</p>
            </div>
        @endif
    </section>
@endsection
