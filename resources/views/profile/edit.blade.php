@extends('layouts.app')
@section('title', 'Meu perfil - Controle de Estoque')
@section('page-title', 'Meu perfil')
@section('content')
    <x-main>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </x-main>
@endsection
