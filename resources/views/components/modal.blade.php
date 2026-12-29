@props(['modal_title', 'save_button' => null])

<div class="modal-header">
    <h5 class="modal-title">{{ $modal_title }}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
</div>

<div class="modal-body">
    {{ $slot }}
</div>

<div class="modal-footer justify-content-between">
    <x-button color="secondary" data-bs-dismiss="modal">Cancelar</x-button>
    {{ $save_button }}
</div>
