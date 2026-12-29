<x-modal modal_title="Visualizar Feedback">
    <div class="row">
        <x-input name="tipo" label="Tipo" :value="$feedback->tipo->label()" cols="6" disabled />
        <x-input name="created_at" label="Data" :value="$feedback->created_at->format('d/m/Y H:i')" cols="6" disabled />
        <x-textarea name="mensagem" label="Mensagem" :value="$feedback->mensagem" rows="8" disabled />
    </div>
</x-modal>
