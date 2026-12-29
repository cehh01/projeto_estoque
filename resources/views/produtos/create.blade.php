<x-modal modal_title="Novo Produto">
    <form id="addForm" novalidate>
        @csrf
        <div class="row">
            <x-input name="nome" label="Nome" maxlength="120" cols="8" required />
            <x-input name="codigo" label="Código" maxlength="30" cols="4" />

            <x-select name="categoria_id" label="Categoria" :data="$categorias" cols="4" required />
            <x-select name="unidade" label="Unidade" :data="$unidades" cols="4" required />
            <x-input name="estoque_minimo" label="Estoque mínimo" type="number" min="0" step="0.001" value="0" cols="4" required />
        </div>
    </form>

    <x-slot name="save_button">
        <x-button color="success" type="submit" form="addForm" id="add">Salvar</x-button>
    </x-slot>
</x-modal>
