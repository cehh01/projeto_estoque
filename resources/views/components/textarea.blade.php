@props(['name', 'label', 'id' => null, 'value' => null, 'required' => false, 'cols' => 12, 'bag' => 'default'])

<div class="col-md-{{ $cols }} mb-3">
    <label for="{{ $id ?? $name }}" class="form-label">
        {{ $label }}
        @if ($required)
            <span class="text-danger" aria-hidden="true">*</span>
        @endif
    </label>

    <textarea name="{{ $name }}" id="{{ $id ?? $name }}"
        @required($required)
        @error($name, $bag) aria-invalid="true" @enderror
        aria-describedby="erro-{{ $id ?? $name }}"
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->getBag($bag)->has($name)])->merge(['rows' => 4]) }}>{{ old($name, $value) }}</textarea>

    <div class="invalid-feedback" id="erro-{{ $id ?? $name }}">{{ $errors->getBag($bag)->first($name) }}</div>
</div>
