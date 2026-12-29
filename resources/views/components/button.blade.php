@props(['color' => 'primary', 'icon' => null, 'size' => null, 'type' => 'button'])

<button type="{{ $type }}" {{ $attributes->class(['btn', "btn-{$color}", "btn-{$size}" => $size]) }}>
    @if ($icon)
        <i class="fa-solid {{ $icon }} me-1" aria-hidden="true"></i>
    @endif
    {{ $slot }}
</button>
