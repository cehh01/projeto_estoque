<main {{ $attributes }}>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        @if (session('success'))
            <x-alert color="success">{{ session('success') }}</x-alert>
        @endif

        @if (session('error'))
            <x-alert color="danger">{{ session('error') }}</x-alert>
        @endif
    </div>

    @isset($page_buttons)
        <div class="row mb-3">
            <div class="col d-flex flex-wrap justify-content-end gap-2">
                {{ $page_buttons }}
            </div>
        </div>
    @endisset

    {{ $slot }}
</main>
