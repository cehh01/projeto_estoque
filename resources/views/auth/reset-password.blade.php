@extends('layouts.guest')
@section('title', 'Criar nova senha - Controle de Estoque')
@section('content')
    <h5 class="mb-3">Criar nova senha</h5>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-input name="email" type="email" label="E-mail" :value="$request->email" required autocomplete="username" />
        <x-input name="password" type="password" label="Nova senha (mínimo de 8 caracteres)" minlength="8" required autofocus autocomplete="new-password" />
        <x-input name="password_confirmation" type="password" label="Confirmar nova senha" minlength="8" required autocomplete="new-password" />

        <x-button type="submit" class="w-100">Salvar nova senha</x-button>
    </form>
@endsection
