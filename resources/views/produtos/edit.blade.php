<x-modal modal_title="Editar Produto">
    <form id="updateForm" novalidate>
        @csrf
        @method('PUT')
        <div class="row">
            <x-input name="nome" label="Nome" :value="$produto->nome" maxlength="120" cols="8" required />
            <x-input name="codigo" label="Código" :value="$produto->codigo" maxlength="30" cols="4" />

            <x-select name="categoria_id" label="Categoria" :data="$categorias" :value="$produto->categoria_id" cols="3" required />
            <x-select name="unidade" label="Unidade" :data="$unidades" :value="$produto->unidade->value" cols="3" required />
            <x-input name="estoque_minimo" label="Estoque mínimo" type="number" min="0" step="0.001" :value="(float) $produto->estoque_minimo" cols="3" required />
            <x-select name="ativo" label="Status" :data="[1 => 'Ativo', 0 => 'Inativo']" :value="(int) $produto->ativo" cols="3" required />
        </div>
    </form>

    <x-slot name="save_button">
        <x-button color="success" type="submit" form="updateForm" id="edit">Salvar</x-button>
    </x-slot>
</x-modal>
