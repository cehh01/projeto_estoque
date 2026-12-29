@extends('layouts.guest')
@section('title', 'Confirmar senha - Controle de Estoque')
@section('content')
    <h5 class="mb-3">Confirmar senha</h5>

    <p class="text-body-secondary mb-3">
        Esta é uma área protegida. Confirme sua senha para continuar.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <x-input name="password" type="password" label="Senha" required autofocus autocomplete="current-password" />

        <x-button type="submit" class="w-100">Confirmar</x-button>
    </form>
@endsection
