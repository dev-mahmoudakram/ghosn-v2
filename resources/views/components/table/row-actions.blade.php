@props(['actions' => ['عرض' => '#', 'تعديل' => '#', 'حذف' => '#']])

<div class="dropdown" data-dropdown style="position: relative;">
    <button type="button" class="btn btn--icon" data-dropdown-trigger aria-label="خيارات">
        <i class="fa-solid fa-ellipsis-vertical"></i>
    </button>
    <div data-dropdown-menu class="dropdown-menu">
        @foreach ($actions as $label => $href)
            <a href="{{ $href }}">{{ $label }}</a>
        @endforeach
    </div>
</div>
