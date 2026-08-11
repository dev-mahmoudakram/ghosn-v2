@props(['points' => [], 'color' => '#2a7a5c', 'width' => 54, 'height' => 22])

@php
    $max = max($points ?: [1]);
    $min = min($points ?: [0]);
    $range = max($max - $min, 1);
    $step = count($points) > 1 ? $width / (count($points) - 1) : $width;
    $coords = collect($points)->values()->map(fn ($v, $i) => round($i * $step, 1) . ',' . round($height - (($v - $min) / $range) * $height, 1))->implode(' ');
@endphp

<svg width="{{ $width }}" height="{{ $height }}" viewBox="0 0 {{ $width }} {{ $height }}" class="chart-svg">
    <polyline points="{{ $coords }}" fill="none" stroke="{{ $color }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
