<x-modal modal_title="Nova Movimentação">
    <form id="addForm" novalidate>
        @csrf
        <div class="row">
            <x-select name="produto_id" label="Produto" :data="$produtos" cols="6" required />
            <x-input name="saldo_atual" label="Saldo atual" cols="3" disabled />
            <x-input name="categoria" label="Categoria" cols="3" disabled />
            <x-select name="tipo" label="Tipo" :data="$tipos" cols="6" required />
            <x-input name="quantidade" label="Quantidade" type="number" min="0.001" step="0.001" cols="6" required />
            <x-textarea name="observacao" label="Observação" maxlength="255" />
        </div>
    </form>

    <x-slot name="save_button">
        <x-button color="success" type="submit" form="addForm">Salvar</x-button>
    </x-slot>
</x-modal>
