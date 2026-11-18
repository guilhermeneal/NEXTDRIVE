@extends('layouts.app')

@php($aEditar = $categoria->exists)

@section('title', ($aEditar ? 'Editar categoria' : 'Nova categoria').' · NextDrive')

@section('content')
    <a class="detail-back" href="{{ route('gestao.categorias.index') }}">← Voltar à gestão</a>
    <section class="page-intro">
        <span class="eyebrow">Área reservada</span>
        <h1>{{ $aEditar ? 'Editar categoria' : 'Criar categoria' }}</h1>
        <p>Defina o nome e uma descrição breve para a categoria.</p>
    </section>

    @include('gestao.partials.messages')

    <form class="management-form" method="POST" action="{{ $aEditar ? route('gestao.categorias.update', $categoria) : route('gestao.categorias.store') }}">
        @csrf
        @if($aEditar) @method('PUT') @endif

        <div class="form-grid">
            <label class="form-field form-wide">Nome *
                <input class="input" type="text" name="nome" value="{{ old('nome', $categoria->nome) }}" maxlength="80" minlength="2" required>
            </label>
            <label class="form-field form-wide">Descrição
                <textarea class="input" name="descricao" rows="5" maxlength="1000">{{ old('descricao', $categoria->descricao) }}</textarea>
            </label>
        </div>

        <div class="management-actions">
            <button class="button button-dark" type="submit">{{ $aEditar ? 'Guardar alterações' : 'Criar categoria' }}</button>
            <a class="button button-quiet-dark" href="{{ route('gestao.categorias.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
