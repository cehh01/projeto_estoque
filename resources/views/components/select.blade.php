@props(['name', 'label', 'data' => [], 'value' => null, 'id' => null, 'required' => false, 'cols' => 12])

<div class="col-md-{{ $cols }} mb-3">
    <label for="{{ $id ?? $name }}" class="form-label">
        {{ $label }}
        @if ($required)
            <span class="text-danger" aria-hidden="true">*</span>
        @endif
    </label>

    <select name="{{ $name }}" id="{{ $id ?? $name }}"
        @required($required)
        @error($name) aria-invalid="true" @enderror
        aria-describedby="erro-{{ $id ?? $name }}"
        {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}>
        <option value="">Selecione</option>
        @foreach ($data as $valor => $rotulo)
            <option value="{{ $valor }}" @selected((string) $valor === (string) old($name, $value))>{{ $rotulo }}</option>
        @endforeach
    </select>

    <div class="invalid-feedback" id="erro-{{ $id ?? $name }}">{{ $errors->first($name) }}</div>
</div>
