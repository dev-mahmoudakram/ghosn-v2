@props(['label', 'name', 'options' => []])

<div class="field">
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'field__control']) }}>
        <option value="">اختر…</option>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected(old($name) == $value)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name) <span style="color:#c53030; font-size:.75rem;">{{ $message }}</span> @enderror
</div>
