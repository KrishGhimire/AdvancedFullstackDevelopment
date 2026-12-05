@props([
    'name',
    'label',
    'value' => '',
    'type' => 'text',
    'min' => null,
    'step' => null,
])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @if($min !== null) min="{{ $min }}" @endif
        @if($step !== null) step="{{ $step }}" @endif
    >

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>

