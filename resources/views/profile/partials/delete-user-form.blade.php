<h5 class="mb-1">Excluir conta</h5>
<p class="text-body-secondary mb-3">Sua conta e todos os seus dados serão apagados. Não é possível desfazer.</p>

<x-button color="danger" data-bs-toggle="modal" data-bs-target="#excluir-conta">Excluir conta</x-button>

<div class="modal fade" id="excluir-conta" tabindex="-1" aria-label="Excluir conta"
    @if ($errors->userDeletion->isNotEmpty()) data-abrir @endif>
    <div class="modal-dialog">
        <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content">
            @csrf
            @method('DELETE')

            <x-modal modal_title="Excluir conta">
                <p class="mb-3">Tem certeza? Todos os seus dados serão apagados. Digite sua senha para confirmar.</p>

                <x-input name="password" id="senha-exclusao" type="password" label="Senha" bag="userDeletion" required autocomplete="current-password" />

                <x-slot name="save_button">
                    <x-button type="submit" color="danger">Excluir conta</x-button>
                </x-slot>
            </x-modal>
        </form>
    </div>
</div>
