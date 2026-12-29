<x-modal modal_title="Novo Feedback">
    <form id="addForm" novalidate>
        @csrf
        <div class="row">
            <x-select name="tipo" label="Tipo" :data="$tipos" cols="6" required />
            <x-textarea name="mensagem" label="Mensagem" maxlength="1000" required />
        </div>
        <small class="text-body-secondary">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>Sugestões e problemas ficam visíveis para qualquer pessoa na página do projeto no GitHub, sem o seu nome. Não escreva dados pessoais na mensagem.
        </small>
    </form>

    <x-slot name="save_button">
        <x-button color="success" type="submit" form="addForm">Enviar</x-button>
    </x-slot>
</x-modal>
