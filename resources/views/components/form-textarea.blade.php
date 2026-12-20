
@props([
    'name',
    'label',
    'value' => '',
    'rows' => 4,
])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->merge(['class' => 'form-control']) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
