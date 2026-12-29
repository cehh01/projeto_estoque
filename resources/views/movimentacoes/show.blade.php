<x-modal modal_title="Visualizar Movimentação">
    <div class="row">
        <x-input name="produto" label="Produto" :value="$movimentacao->produto->nome" cols="8" disabled />
        <x-input name="created_at" label="Data" :value="$movimentacao->created_at->format('d/m/Y H:i')" cols="4" disabled />
        <x-input name="tipo" id="tipo_show" label="Tipo" :value="$movimentacao->tipo->label()" cols="3" disabled />
        <x-input name="quantidade" label="Quantidade" :value="str_replace('.', ',', (float) $movimentacao->quantidade).' '.$movimentacao->produto->unidade->sigla()" cols="3" disabled />
        <x-input name="saldo_anterior" label="Saldo anterior" :value="str_replace('.', ',', (float) $movimentacao->saldo_anterior).' '.$movimentacao->produto->unidade->sigla()" cols="3" disabled />
        <x-input name="saldo_posterior" label="Saldo posterior" :value="str_replace('.', ',', (float) $movimentacao->saldo_posterior).' '.$movimentacao->produto->unidade->sigla()" cols="3" disabled />
        <x-textarea name="observacao" label="Observação" :value="$movimentacao->observacao" disabled />
    </div>
</x-modal>
