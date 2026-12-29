@extends('layouts.guest')
@section('title', 'Recuperar senha - Controle de Estoque')
@section('content')
    <h5 class="mb-3">Recuperar senha</h5>

    <p class="text-body-secondary">
        Informe o e-mail da sua conta. Vamos enviar um link para você criar uma nova senha.
    </p>

    @if (session('status'))
        <div class="alert alert-success small" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <x-input name="email" type="email" label="E-mail" required autofocus autocomplete="username" />

        <x-button type="submit" class="w-100">Enviar link</x-button>
    </form>

    <p class="text-center mt-3 mb-0">
        <a href="{{ route('login') }}">Voltar para o login</a>
    </p>
@endsection
