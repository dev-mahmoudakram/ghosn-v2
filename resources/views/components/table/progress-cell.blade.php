@props(['label', 'percent', 'tone' => 'green'])

<div class="cell-progress cell-progress--{{ $tone }}">
    <div class="cell-progress__row">
        <span class="cell-progress__label">{{ $label }}</span>
        <span class="tnum">{{ $percent }}%</span>
    </div>
    <div class="cell-progress__track">
        <div class="cell-progress__fill" style="width: {{ $percent }}%"></div>
    </div>
</div>
