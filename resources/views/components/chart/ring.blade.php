{{-- Concentric radial rings. `$segments` = [['label' => 'B2B', 'percent' => 89, 'color' => '#2a7a5c'], ...] --}}
@props(['segments' => [], 'centerValue' => null, 'centerCaption' => null])

@php
    $radii = [84, 62, 40];
@endphp

<div class="ring-chart">
    <svg viewBox="0 0 200 200" class="chart-svg">
        @foreach ($segments as $i => $seg)
            @php
                $r = $radii[$i] ?? (84 - $i * 22);
                $circumference = 2 * M_PI * $r;
                $offset = $circumference * (1 - ($seg['percent'] / 100));
            @endphp
            <circle cx="100" cy="100" r="{{ $r }}" fill="none" stroke="#eef2ee" stroke-width="14"/>
            <circle cx="100" cy="100" r="{{ $r }}" fill="none" stroke="{{ $seg['color'] }}" stroke-width="14"
                stroke-linecap="round" stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $offset }}"
                transform="rotate(-90 100 100)" class="ring-chart"/>
        @endforeach
    </svg>

    @if ($centerValue)
        <div class="ring-chart__center">
            <span class="ring-chart__value tnum">{{ $centerValue }}</span>
            @if ($centerCaption) <span class="ring-chart__caption">{{ $centerCaption }}</span> @endif
        </div>
    @endif
</div>

@if (count($segments))
    <div style="margin-top: .75rem; display:flex; flex-direction:column; gap:.625rem; font-size:.875rem;">
        @foreach ($segments as $seg)
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <span style="display:flex; align-items:center; gap:.5rem;">
                    <span class="chart-card__legend-dot" style="background:{{ $seg['color'] }}"></span>{{ $seg['label'] }}
                </span>
                <span class="tnum" style="font-weight:500;">{{ $seg['percent'] }}%</span>
            </div>
        @endforeach
    </div>
@endif
