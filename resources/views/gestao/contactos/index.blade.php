@extends('layouts.app')

@section('title', 'Mensagens de contacto · NextDrive')

@section('content')
    <section class="page-intro">
        <span class="eyebrow">Área reservada</span>
        <h1>Mensagens de contacto</h1>
        <p>Mensagens recebidas pelo formulário da NextDrive.</p>
    </section>

    <div class="management-actions">
        <a class="button button-quiet-dark" href="{{ route('gestao.veiculos.index') }}">Voltar à gestão</a>
    </div>

    <div class="management-list">
        @forelse($mensagens as $mensagem)
            <article class="contact-message">
                <div class="contact-message-heading">
                    <div>
                        <h2>{{ $mensagem->assunto }}</h2>
                        <p>{{ $mensagem->nome }} · {{ $mensagem->email }}</p>
                    </div>
                    <time datetime="{{ $mensagem->created_at->toISOString() }}">{{ $mensagem->created_at->format('d/m/Y H:i') }}</time>
                </div>
                <p class="contact-message-body">{{ $mensagem->mensagem }}</p>
            </article>
        @empty
            <div class="empty">
                <strong>Ainda não há mensagens.</strong>
                <p>As mensagens enviadas pelo formulário aparecerão aqui.</p>
            </div>
        @endforelse
    </div>

    <div class="pagination">{{ $mensagens->links('pagination.nextdrive') }}</div>
@endsection
