@props(['color' => 'success'])

<div role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000"
    {{ $attributes->class(['toast w-auto shadow-sm', "bg-{$color}-subtle text-{$color}-emphasis border-{$color}-subtle"]) }}>
    <div class="d-flex align-items-center px-3 py-2 small">
        <i @class([
            'fa-solid me-2',
            'fa-circle-check' => $color === 'success',
            'fa-circle-xmark' => $color === 'danger',
            'fa-triangle-exclamation' => $color === 'warning',
            'fa-circle-info' => ! in_array($color, ['success', 'danger', 'warning']),
        ]) aria-hidden="true"></i>
        <div class="me-auto">{{ $slot }}</div>
        <button type="button" class="btn-close small ms-3" data-bs-dismiss="toast" aria-label="Fechar aviso"></button>
    </div>
</div>
