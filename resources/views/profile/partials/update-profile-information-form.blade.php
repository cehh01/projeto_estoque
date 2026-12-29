<h5 class="mb-1">Dados da conta</h5>
<p class="text-body-secondary mb-3">Atualize seu nome e seu e-mail.</p>

<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH')

    <div class="row">
        <x-input name="name" label="Nome" cols="6" :value="$user->name" maxlength="255" required autocomplete="name" />
        <x-input name="email" type="email" label="E-mail" cols="6" :value="$user->email" maxlength="255" required autocomplete="username" />
    </div>

    <x-button type="submit">Salvar</x-button>
</form>
