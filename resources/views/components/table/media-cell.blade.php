@props(['image', 'title', 'subtitle'])

<div class="cell-media">
    <img src="{{ $image }}" alt="{{ $title }}" class="cell-media__thumb">
    <div>
        <p class="cell-media__title">{{ $title }}</p>
        <p class="cell-media__subtitle">{{ $subtitle }}</p>
    </div>
</div>
