@extends('layouts.app')

@section('title', 'Mensagens de contacto · NextDrive')

@section('content')
    <section class="contact-admin-page">
        <header class="contact-admin-header">
            <div class="contact-admin-copy">
                <span class="eyebrow">Área reservada · Gestão</span>
                <h1>Mensagens de contacto</h1>
                <p>Consulte as mensagens enviadas através do formulário da NextDrive.</p>
            </div>
            <div class="contact-admin-tools">
                <span class="contact-admin-count"><strong>{{ $mensagens->total() }}</strong> {{ $mensagens->total() === 1 ? 'mensagem' : 'mensagens' }}</span>
                <a class="button button-dark" href="{{ route('gestao.veiculos.index') }}"><span aria-hidden="true">←</span> Voltar à gestão</a>
            </div>
        </header>

        <div class="contact-admin-list">
        @forelse($mensagens as $mensagem)
            <article class="contact-message">
                <div class="contact-message-heading">
                    <div>
                        <span class="contact-message-label">Assunto</span>
                        <h2>{{ $mensagem->assunto }}</h2>
                    </div>
                    <time datetime="{{ $mensagem->created_at->toISOString() }}"><span aria-hidden="true">◷</span> {{ $mensagem->created_at->format('d/m/Y · H:i') }}</time>
                </div>
                <div class="contact-message-sender">
                    <span class="contact-message-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($mensagem->nome, 0, 1)) }}</span>
                    <div><strong>{{ $mensagem->nome }}</strong><a href="mailto:{{ $mensagem->email }}">{{ $mensagem->email }}</a></div>
                </div>
                <p class="contact-message-body">{{ $mensagem->mensagem }}</p>
            </article>
        @empty
            <div class="empty contact-admin-empty">
                <strong>Ainda não há mensagens.</strong>
                <p>As mensagens enviadas pelo formulário aparecerão aqui.</p>
            </div>
        @endforelse
        </div>

        <div class="pagination">{{ $mensagens->links('pagination.nextdrive') }}</div>
    </section>
@endsection
