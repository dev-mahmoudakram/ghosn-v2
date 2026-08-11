@props(['submitLabel' => 'حفظ', 'cancelHref' => '#'])

<div class="form-actions">
    <a href="{{ $cancelHref }}" class="btn btn--ghost">إلغاء</a>
    <button type="submit" class="btn btn--primary">{{ $submitLabel }}</button>
</div>
