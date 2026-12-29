<x-modal modal_title="Visualizar Produto">
    <form id="deleteForm">
        @csrf
        @method('DELETE')
        <div class="row">
            <x-input name="nome" label="Nome" :value="$produto->nome" cols="8" disabled />
            <x-input name="codigo" label="Código" :value="$produto->codigo" cols="4" disabled />
            <x-select name="categoria_id" label="Categoria" :data="[$produto->categoria_id => $produto->categoria->nome]" :value="$produto->categoria_id" cols="3" disabled />
            <x-select name="unidade" label="Unidade" :data="[$produto->unidade->value => $produto->unidade->label()]" :value="$produto->unidade->value" cols="3" disabled />
            <x-input name="estoque_minimo" label="Estoque mínimo" type="number" :value="(float) $produto->estoque_minimo" cols="3" disabled />
            <x-select name="ativo" label="Status" :data="[1 => 'Ativo', 0 => 'Inativo']" :value="(int) $produto->ativo" cols="3" disabled />
        </div>
    </form>
</x-modal>
