@props(['label', 'name', 'type' => 'text', 'placeholder' => '', 'action' => null])

<div class="field {{ $action ? 'field--with-action' : '' }}">
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>
    <div style="position:relative;">
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            value="{{ old($name) }}"
            {{ $attributes->merge(['class' => 'field__control']) }}
        >
        @if ($action)
            <button type="button" class="field__inline-action">{{ $action }}</button>
        @endif
    </div>
    @error($name) <span style="color:#c53030; font-size:.75rem;">{{ $message }}</span> @enderror
</div>
