{{-- Inbound (above baseline) vs outbound (below baseline) bar chart.
     `$labels` = ['أسبوع 1', ...]  `$inbound` / `$outbound` = matching value arrays (0-100 scale). --}}
@props(['labels' => [], 'inbound' => [], 'outbound' => [], 'inboundColor' => '#2a7a5c', 'outboundColor' => '#b37d4e'])

@php
    $count = max(count($labels), 1);
    $slotWidth = 800 / $count;
    $barWidth = min(34, $slotWidth * 0.4);
@endphp

<div style="position:relative; height:220px;">
    <div style="position:absolute; inset-inline:0; top:50%; border-top:1px solid #e1e7e2;"></div>
    <svg viewBox="0 0 800 220" preserveAspectRatio="none" class="chart-svg" style="height:100%;">
        @foreach ($labels as $i => $label)
            @php
                $x = $i * $slotWidth + ($slotWidth - $barWidth) / 2;
                $inH = ($inbound[$i] ?? 0) * 0.8;
                $outH = ($outbound[$i] ?? 0) * 0.8;
            @endphp
            <rect x="{{ $x }}" y="{{ 110 - $inH }}" width="{{ $barWidth }}" height="{{ $inH }}" rx="4" fill="{{ $inboundColor }}"/>
            <rect x="{{ $x }}" y="110" width="{{ $barWidth }}" height="{{ $outH }}" rx="4" fill="{{ $outboundColor }}"/>
        @endforeach
    </svg>
    <div style="position:absolute; inset-inline:0; bottom:0; display:flex; justify-content:space-between; font-size:.6875rem; color:#637a6d; padding-inline:.25rem;">
        @foreach ($labels as $label)
            <span>{{ $label }}</span>
        @endforeach
    </div>
</div>
