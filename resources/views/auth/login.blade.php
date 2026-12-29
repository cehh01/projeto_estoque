@extends('layouts.guest')
@section('title', 'Entrar - Controle de Estoque')
@section('content')
    <h5 class="mb-3">Entrar</h5>

    @if (session('status'))
        <div class="alert alert-success small" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-input name="email" type="email" label="E-mail" required autofocus autocomplete="username" />
        <x-input name="password" type="password" label="Senha" required autocomplete="current-password" />

        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label">Lembrar de mim</label>
            </div>
            <a href="{{ route('password.request') }}">Esqueci minha senha</a>
        </div>

        <x-button type="submit" class="w-100">Entrar</x-button>
    </form>

    <p class="text-center mt-3 mb-0">
        Ainda não tem conta? <a href="{{ route('register') }}">Cadastre-se</a>
    </p>
@endsection
