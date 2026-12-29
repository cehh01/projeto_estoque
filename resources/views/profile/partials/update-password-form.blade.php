<h5 class="mb-1">Alterar senha</h5>
<p class="text-body-secondary mb-3">A nova senha deve ter no mínimo 8 caracteres.</p>

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')

    <div class="row">
        <x-input name="current_password" type="password" label="Senha atual" cols="4" bag="updatePassword" required autocomplete="current-password" />
        <x-input name="password" id="nova-senha" type="password" label="Nova senha" cols="4" bag="updatePassword" minlength="8" required autocomplete="new-password" />
        <x-input name="password_confirmation" type="password" label="Confirmar nova senha" cols="4" bag="updatePassword" minlength="8" required autocomplete="new-password" />
    </div>

    <x-button type="submit">Alterar senha</x-button>
</form>
