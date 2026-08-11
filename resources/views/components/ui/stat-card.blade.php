@props(['icon', 'label', 'value', 'trend' => null, 'tone' => 'green'])

<div class="stat-card">
    <div class="stat-card__icon stat-card__icon--{{ $tone }}">
        <i class="fa-solid {{ $icon }}"></i>
    </div>
    <div class="stat-card__body">
        <p class="stat-card__label">{{ $label }}</p>
        <p class="stat-card__value">{{ $value }}</p>
    </div>
    @if ($trend)
        <span class="stat-card__trend">{{ $trend }}</span>
    @endif
</div>
