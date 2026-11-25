@extends('layouts.app')

@section('title', 'Gestão de categorias · NextDrive')

@section('content')
    <section class="page-intro">
        <span class="eyebrow">Área reservada</span>
        <h1>Gestão de categorias</h1>
        <p>Organize os tipos de veículo disponíveis no catálogo.</p>
    </section>

    <div class="management-actions">
        <a class="button button-dark" href="{{ route('gestao.categorias.create') }}">Nova categoria</a>
        <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.index') }}">Gerir veículos</a>
    </div>

    @include('partials.feedback')

    <div class="management-list">
        @forelse($categorias as $categoria)
            <article class="management-row">
                <div>
                    <strong>{{ $categoria->nome }}</strong>
                    <span>{{ $categoria->veiculos_count }} {{ $categoria->veiculos_count === 1 ? 'veículo associado' : 'veículos associados' }}</span>
                </div>
                <div class="management-actions compact">
                    <a class="button button-quiet-dark" href="{{ route('gestao.categorias.edit', $categoria) }}">Editar</a>
                    <form method="POST" action="{{ route('gestao.categorias.destroy', $categoria) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button button-danger" type="submit">Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty"><strong>Ainda não há categorias.</strong><p>Crie uma categoria antes de adicionar veículos.</p></div>
        @endforelse
    </div>

    <div class="pagination">{{ $categorias->links('pagination.nextdrive') }}</div>
@endsection
