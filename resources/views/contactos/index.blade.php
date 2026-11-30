@extends('layouts.app')

@section('title', 'Contactos · NextDrive')

@section('content')
    <section class="page-intro">
        <span class="eyebrow">Estamos aqui para ajudar</span>
        <h1>Fala connosco</h1>
        <p>Envia uma mensagem sobre um veículo, uma categoria ou qualquer questão relacionada com a NextDrive.</p>
    </section>

    @include('partials.feedback')

    <section class="contact-layout">
        <aside class="contact-info">
            <span class="eyebrow">Contacto NextDrive</span>
            <h2>Como podemos ajudar?</h2>
            <p>Email: nextdrive@staff.pt</p>
            <p>Preenche o formulário e a tua mensagem ficará disponível para a equipa do stand.</p>
            <p class="contact-note">O formulário guarda a mensagem na plataforma. Não envia emails.</p>
        </aside>

        <form class="management-form contact-form" method="POST" action="{{ route('contactos.store') }}">
            @csrf
            <div class="form-grid">
                <label class="form-field">
                    Nome
                    <input class="input" type="text" name="nome" value="{{ old('nome') }}" maxlength="120" autocomplete="name" required>
                </label>
                <label class="form-field">
                    Email
                    <input class="input" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                </label>
                <label class="form-field form-wide">
                    Assunto
                    <input class="input" type="text" name="assunto" value="{{ old('assunto', request('assunto')) }}" maxlength="150" required>
                </label>
                <label class="form-field form-wide">
                    Mensagem
                    <textarea class="input" name="mensagem" rows="6" maxlength="5000" required>{{ old('mensagem', request('mensagem')) }}</textarea>
                    <small>Escreve pelo menos 10 caracteres.</small>
                </label>
            </div>
            <div class="management-actions auth-actions">
                <button class="button button-primary" type="submit">Enviar mensagem <span aria-hidden="true">→</span></button>
            </div>
        </form>
    </section>
@endsection
