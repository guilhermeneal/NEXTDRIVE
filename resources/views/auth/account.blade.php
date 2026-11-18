@extends('layouts.app')

@section('title', 'A minha conta · NextDrive')

@section('content')
<section class="page-intro">
    <span class="eyebrow">Área reservada</span>
    <h1>Olá, {{ $user->name }}</h1>
    <p>Iniciou sessão com {{ $user->email }}.
        @if($user->is_admin)
            Tem acesso de administrador à gestão de veículos e categorias.
        @else
            A sua conta tem acesso de utilizador.
        @endif
    </p>
</section>

@include('partials.feedback')

<div class="management-actions">
    @if($user->is_admin)
        <a class="button button-primary" href="{{ route('gestao.veiculos.index') }}">Abrir gestão</a>
    @endif
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="button button-quiet-dark" type="submit">Terminar sessão</button>
    </form>
</div>
@endsection
