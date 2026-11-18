@extends('layouts.app')

@section('title', 'Criar conta · NextDrive')

@section('content')
<section class="page-intro">
    <span class="eyebrow">Junte-se à NextDrive</span>
    <h1>Criar conta</h1>
    <p>Registe-se para acompanhar a sua conta.</p>
</section>

<form class="management-form auth-form" method="POST" action="{{ route('registo.store') }}">
    @csrf
    @include('partials.feedback')

    <div class="form-grid">
        <label class="form-field form-wide" for="name">Nome
            <input class="input" id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="120" required autofocus>
        </label>
        <label class="form-field form-wide" for="email">Email
            <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
        </label>
        <label class="form-field" for="password">Palavra-passe
            <input class="input" id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
            <small>Use pelo menos 8 caracteres.</small>
        </label>
        <label class="form-field" for="password_confirmation">Confirmar palavra-passe
            <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
        </label>
    </div>

    <div class="management-actions auth-actions">
        <button class="button button-primary" type="submit">Criar conta</button>
        <a class="button button-quiet-dark" href="{{ route('login') }}">Já tenho conta</a>
    </div>
</form>
@endsection
