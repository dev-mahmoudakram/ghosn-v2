@props(['placeholder' => 'بحث…'])

<div class="filter-bar" data-filter>
    <div class="filter-bar__search-group">
        <div class="filter-bar__search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="{{ $placeholder }}">
        </div>
        <button type="button" class="btn btn--outline" data-filter-toggle>
            <i class="fa-solid fa-sliders"></i> تصفية
        </button>
    </div>

    <div class="filter-bar__actions">
        {{ $slot ?? '' }}
    </div>
</div>
