<x-modal modal_title="Movimentar Produto">
    <form id="movimentacaoForm" novalidate>
        @csrf
        <div class="row">
            <x-input name="nome" label="Nome" :value="$produto->nome" cols="8" disabled />
            <x-input name="saldo_atual" label="Saldo atual" :value="str_replace('.', ',', (float) $produto->saldo_atual).' '.$produto->unidade->sigla()" cols="4" disabled />
            <x-select name="tipo" label="Tipo" :data="$tipos" cols="6" required />
            <x-input name="quantidade" label="Quantidade" type="number" min="0.001" step="0.001" cols="6" required />
            <x-textarea name="observacao" label="Observação" maxlength="255" />
        </div>
    </form>

    <x-slot name="save_button">
        <x-button color="success" type="submit" form="movimentacaoForm">Salvar</x-button>
    </x-slot>
</x-modal>
