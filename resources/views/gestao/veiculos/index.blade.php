@extends('layouts.app')

@section('title', 'Gestão de veículos · NextDrive')

@section('content')
    <section class="page-intro">
        <span class="eyebrow">Área reservada</span>
        <h1>Gestão de veículos</h1>
        <p>Crie e atualize os anúncios publicados pela NextDrive.</p>
    </section>

    <div class="management-actions">
        <a class="button button-dark" href="{{ route('gestao.veiculos.create') }}">Novo veículo</a>
        <a class="button button-quiet-dark" href="{{ route('gestao.categorias.index') }}">Gerir categorias</a>
    </div>

    @include('partials.feedback')

    <div class="management-list">
        @forelse($veiculos as $veiculo)
            <article class="management-row">
                <div>
                    <strong>{{ $veiculo->marca }} {{ $veiculo->modelo }}</strong>
                    <span>{{ $veiculo->categoria->nome }} · {{ $veiculo->ano }} · {{ number_format((float) $veiculo->preco, 2, ',', '.') }} €</span>
                </div>
                <div class="management-actions compact">
                    <span class="status-pill {{ $veiculo->vendido ? 'status-sold' : '' }}">{{ $veiculo->vendido ? 'Vendido' : 'Disponível' }}</span>
                    <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.edit', $veiculo) }}">Editar</a>
                    <form method="POST" action="{{ route('gestao.veiculos.destroy', $veiculo) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button button-danger" type="submit">Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty"><strong>Ainda não há veículos.</strong><p>Crie o primeiro anúncio da NextDrive.</p></div>
        @endforelse
    </div>

    <div class="pagination">{{ $veiculos->links('pagination.nextdrive') }}</div>
@endsection
