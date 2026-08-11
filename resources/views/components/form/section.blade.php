@props(['icon' => null, 'title'])

<section class="form-section">
    <h2 class="form-section__title">
        @if ($icon) <i class="fa-solid {{ $icon }}"></i> @endif
        {{ $title }}
    </h2>
    <div {{ $attributes->merge(['class' => 'form-section__grid']) }}>
        {{ $slot }}
    </div>
</section>
