{{-- Multi-series area/line chart. `$lines` = [['label'=>'الترطيب','color'=>'#2a7a5c','values'=>[..0-100..]], ...]
     `$labels` = x-axis labels. Straight-segment polylines (swap for smoothed
     bezier paths later if design calls for it — keep the data contract the same). --}}
@props(['lines' => [], 'labels' => [], 'height' => 200, 'width' => 1000])

@php
    $gridLines = [50, 100, 150];
@endphp

<div style="position:relative; height:{{ $height }}px; width:100%;">
    <svg viewBox="0 0 {{ $width }} {{ $height }}" preserveAspectRatio="none" class="chart-svg">
        @foreach ($gridLines as $gy)
            <line x1="0" y1="{{ $gy }}" x2="{{ $width }}" y2="{{ $gy }}" stroke="#eef2ee" stroke-width="1"/>
        @endforeach

        @foreach ($lines as $li => $line)
            @php
                $values = $line['values'];
                $step = count($values) > 1 ? $width / (count($values) - 1) : $width;
                $points = collect($values)->values()->map(fn ($v, $i) => round($i * $step, 1) . ',' . round($height - ($v / 100) * $height, 1));
                $polyline = $points->implode(' ');
                $areaPoints = $polyline . " {$width},{$height} 0,{$height}";
                $gradId = 'chartGrad' . $li;
            @endphp
            <defs>
                <linearGradient id="{{ $gradId }}" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="{{ $line['color'] }}" stop-opacity=".2"/>
                    <stop offset="100%" stop-color="{{ $line['color'] }}" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <polygon points="{{ $areaPoints }}" fill="url(#{{ $gradId }})"/>
            <polyline points="{{ $polyline }}" fill="none" stroke="{{ $line['color'] }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        @endforeach
    </svg>

    @if (count($labels))
        <div style="position:absolute; inset-inline:0; bottom:0; display:flex; justify-content:space-between; font-size:.6875rem; color:#637a6d; padding-inline:.25rem;">
            @foreach ($labels as $label)<span>{{ $label }}</span>@endforeach
        </div>
    @endif
</div>

@if (count($lines) > 1)
    <div class="chart-card__legend" style="margin-top:.75rem;">
        @foreach ($lines as $line)
            <span><span class="chart-card__legend-dot" style="background:{{ $line['color'] }}"></span>{{ $line['label'] }}</span>
        @endforeach
    </div>
@endif
