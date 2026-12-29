@extends('layouts.guest')
@section('title', 'Confirmar e-mail - Controle de Estoque')
@section('content')
    <h5 class="mb-3">Confirme seu e-mail</h5>

    <p class="text-body-secondary mb-3">
        Enviamos um link de confirmação para o seu e-mail. Clique nele para começar a usar o sistema.
        Se não recebeu, podemos enviar outro.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success small" role="alert">Enviamos um novo link para o seu e-mail.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-2">
        @csrf
        <x-button type="submit" class="w-100">Reenviar e-mail</x-button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-button type="submit" color="light" class="w-100">Sair</x-button>
    </form>
@endsection
