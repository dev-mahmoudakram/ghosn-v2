@props(['currentPage' => 1, 'lastPage' => 1, 'total' => 0, 'label' => 'عنصر'])

<div class="pagination">
    <p>عرض صفحة {{ $currentPage }} من أصل {{ $lastPage }} — {{ $total }} {{ $label }}</p>
    <div class="pagination__pages">
        <button type="button" class="pagination__btn" {{ $currentPage <= 1 ? 'disabled' : '' }}>
            <i class="fa-solid fa-chevron-right"></i>
        </button>

        @for ($p = 1; $p <= $lastPage; $p++)
            <button type="button" class="pagination__btn {{ $p === $currentPage ? 'is-active' : '' }}">{{ $p }}</button>
        @endfor

        <button type="button" class="pagination__btn" {{ $currentPage >= $lastPage ? 'disabled' : '' }}>
            <i class="fa-solid fa-chevron-left"></i>
        </button>
    </div>
</div>
