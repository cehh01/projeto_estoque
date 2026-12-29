@props(['title', 'value', 'icon', 'color' => 'primary'])

<div class="col-sm-6 col-xl">
    <div class="card border-0 border-start border-4 border-{{ $color }} shadow-sm h-100">
        <div class="card-body d-flex align-items-center">
            <div class="col">
                <small class="d-block text-secondary">{{ $title }}</small>
                <span class="fs-4 fw-bold text-{{ $color }}">{{ $value }}</span>
            </div>
            <div class="col-auto">
                <span class="d-inline-block p-2 rounded-3 bg-{{ $color }}-subtle text-{{ $color }}">
                    <i class="fa-regular {{ $icon }} fa-fw fs-3" aria-hidden="true"></i>
                </span>
            </div>
        </div>
    </div>
</div>
