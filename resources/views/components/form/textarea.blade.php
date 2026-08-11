@props(['label', 'name', 'rows' => 3, 'placeholder' => ''])

<div class="field">
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'field__control']) }}>{{ old($name) }}</textarea>
    @error($name) <span style="color:#c53030; font-size:.75rem;">{{ $message }}</span> @enderror
</div>
