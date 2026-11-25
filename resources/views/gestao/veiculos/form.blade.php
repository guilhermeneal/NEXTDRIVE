@extends('layouts.app')

@php($aEditar = $veiculo->exists)

@section('title', ($aEditar ? 'Editar veículo' : 'Novo veículo').' · NextDrive')

@section('content')
    <a class="detail-back" href="{{ route('gestao.veiculos.index') }}">← Voltar à gestão</a>
    <section class="page-intro">
        <span class="eyebrow">Área reservada</span>
        <h1>{{ $aEditar ? 'Editar veículo' : 'Criar veículo' }}</h1>
        <p>Preencha os dados do anúncio. Os campos assinalados são obrigatórios.</p>
    </section>

    @include('partials.feedback')

    <form class="management-form" method="POST" enctype="multipart/form-data" action="{{ $aEditar ? route('gestao.veiculos.update', $veiculo) : route('gestao.veiculos.store') }}">
        @csrf
        @if($aEditar) @method('PUT') @endif

        <div class="form-grid">
            <label class="form-field">Categoria *
                <select class="input" name="categoria_id" required>
                    <option value="">Selecione uma categoria</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((string) old('categoria_id', $veiculo->categoria_id) === (string) $categoria->id)>{{ $categoria->nome }}</option>
                    @endforeach
                </select>
                @if($categorias->isEmpty())<small>Crie primeiro uma categoria para poder adicionar veículos.</small>@endif
            </label>
            <label class="form-field">Marca *
                <select class="input" name="marca" required>
                    <option value="">Selecione uma marca</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca }}" @selected(old('marca', $veiculo->marca) === $marca)>{{ $marca }}</option>
                    @endforeach
                </select>
            </label>
            <label class="form-field">Modelo *
                <input class="input" type="text" name="modelo" value="{{ old('modelo', $veiculo->modelo) }}" maxlength="120" required>
            </label>
            <label class="form-field">Ano *
                <input class="input" type="number" name="ano" value="{{ old('ano', $veiculo->ano) }}" min="1900" max="{{ now()->year + 1 }}" required>
            </label>
            <label class="form-field">Preço (€) *
                <input class="input" type="number" name="preco" value="{{ old('preco', $veiculo->preco) }}" min="0" max="99999999.99" step="0.01" required>
            </label>
            <label class="form-field">Quilometragem *
                <input class="input" type="number" name="quilometragem" value="{{ old('quilometragem', $veiculo->quilometragem ?? 0) }}" min="0" max="4294967295" step="1" required>
            </label>
            <label class="form-field form-wide">Imagem do veículo
                <input class="input" type="file" name="imagem" accept="image/jpeg,image/png,image/webp">
                <small>JPG, PNG ou WebP. Tamanho máximo: 5 MB.</small>
                @if($veiculo->imagem_url)
                    <img class="upload-preview" src="{{ $veiculo->imagem_url }}" alt="Imagem atual do veículo">
                    <small>Escolha outra imagem apenas se quiser substituir a atual.</small>
                @endif
            </label>
            <label class="form-field form-wide">Descrição *
                <textarea class="input" name="descricao" rows="5" minlength="20" maxlength="5000" required>{{ old('descricao', $veiculo->descricao) }}</textarea>
            </label>
            <label class="checkbox-field form-wide">
                <input type="checkbox" name="vendido" value="1" @checked(old('vendido', $veiculo->vendido))>
                Marcar este veículo como vendido
            </label>
        </div>

        <div class="management-actions">
            <button class="button button-dark" type="submit">{{ $aEditar ? 'Guardar alterações' : 'Criar veículo' }}</button>
            <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
