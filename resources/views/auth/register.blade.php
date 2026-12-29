@extends('layouts.guest')
@section('title', 'Criar conta - Controle de Estoque')
@section('content')
    <h5 class="mb-3">Criar conta</h5>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <x-input name="name" label="Nome" maxlength="255" required autofocus autocomplete="name" />
        <x-input name="email" type="email" label="E-mail" maxlength="255" required autocomplete="username" />
        <x-input name="password" type="password" label="Senha (mínimo de 8 caracteres)" minlength="8" required autocomplete="new-password" />
        <x-input name="password_confirmation" type="password" label="Confirmar senha" minlength="8" required autocomplete="new-password" />

        <x-button type="submit" class="w-100">Criar conta</x-button>
    </form>

    <p class="text-center mt-3 mb-0">
        Já tem conta? <a href="{{ route('login') }}">Entrar</a>
    </p>
@endsection
