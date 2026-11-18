@extends('layouts.app')

@section('title', 'Iniciar sessão · NextDrive')

@section('content')
<section class="page-intro">
    <span class="eyebrow">Bem-vindo de volta</span>
    <h1>Iniciar sessão</h1>
    <p>Aceda à sua conta NextDrive.</p>
</section>

<form class="management-form auth-form" method="POST" action="{{ route('login.store') }}">
    @csrf
    @include('partials.feedback')

    <div class="form-grid">
        <label class="form-field form-wide" for="email">Email
            <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </label>
        <label class="form-field form-wide" for="password">Palavra-passe
            <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
        </label>
        <label class="checkbox-field form-wide" for="remember">
            <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
            Manter sessão iniciada
        </label>
    </div>

    <div class="management-actions auth-actions">
        <button class="button button-primary" type="submit">Entrar</button>
        <a class="button button-quiet-dark" href="{{ route('registo') }}">Criar conta</a>
    </div>
</form>
@endsection
