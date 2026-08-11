@extends('layouts.app')

@section('title', 'لوحة التحكم')
@php($activeNav = 'dashboard')

@section('topbar-start')
    <div class="topbar__search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" placeholder="ابحث عن شتلة، مستودع أو فاتورة…">
    </div>
@endsection

@section('content')

    {{-- Hero area chart --}}
    <div class="card" style="margin-bottom: 1.25rem;">
        <div class="card__header">
            <div>
                <h1 class="card__title">صحة المخزون حسب المشتل</h1>
                <p class="card__subtitle">مؤشرات الترطيب والنمو عبر المواقع · آخر تحديث اليوم {{ $updatedAt ?? '09:41' }}</p>
            </div>
            <div class="chart-card__legend">
                <span><span class="chart-card__legend-dot" style="background:#2a7a5c"></span>الترطيب</span>
                <span><span class="chart-card__legend-dot" style="background:#b37d4e"></span>معدل النمو</span>
            </div>
        </div>

        <x-chart.area
            :lines="[
                ['label' => 'الترطيب', 'color' => '#2a7a5c', 'values' => $moistureSeries],
                ['label' => 'معدل النمو', 'color' => '#b37d4e', 'values' => $growthSeries],
            ]"
            :labels="$nurseryLabels"
        />
    </div>

    {{-- KPI row --}}
    <div class="kpi-grid">
        @foreach ($kpis as $kpi)
            <x-ui.stat-card :icon="$kpi['icon']" :label="$kpi['label']" :value="$kpi['value']" :trend="$kpi['trend'] ?? null" :tone="$kpi['tone'] ?? 'green'" />
        @endforeach
    </div>

    {{-- Table + ring chart --}}
    <div class="dash-grid-12">
        <section class="card card--flush col-8">
            <div style="padding:1.25rem 1.25rem 0; display:flex; align-items:center; justify-content:space-between;">
                <h2 class="card__title" style="margin:0;">حركة المخزون الأخيرة</h2>
                <a href="#" class="btn btn--ghost" style="color:#2a7a5c;">عرض الكل</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>الصنف</th><th>المشتل</th><th>الكمية</th><th>الحالة</th><th>التاريخ</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentMovements as $row)
                            <tr>
                                <td><x-table.media-cell :image="$row['image']" :title="$row['title']" :subtitle="$row['sku']" /></td>
                                <td class="text-sub">{{ $row['nursery'] }}</td>
                                <td class="tnum" style="font-weight:600;">{{ $row['qty'] }}</td>
                                <td><x-ui.badge :variant="$row['statusVariant']">{{ $row['status'] }}</x-ui.badge></td>
                                <td class="text-sub">{{ $row['date'] }}</td>
                                <td><x-table.row-actions /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card col-4">
            <h2 class="card__title" style="margin-bottom:.25rem;">توزيع المبيعات</h2>
            <p class="card__subtitle" style="margin-bottom:.75rem;">حسب قناة البيع</p>
            <x-chart.ring :segments="$salesChannels" center-value="89%" center-caption="هدف ربعي" />
        </section>
    </div>

    {{-- Bar chart + quick actions --}}
    <div class="dash-grid-12">
        <section class="card col-8">
            <div class="card__header">
                <div>
                    <h2 class="card__title">معاملات المخزون</h2>
                    <p class="card__subtitle">وارد (أعلى) مقابل صادر (أسفل) — آخر 8 أسابيع</p>
                </div>
                <div class="chart-card__legend">
                    <span><span class="chart-card__legend-dot" style="background:#2a7a5c"></span>وارد</span>
                    <span><span class="chart-card__legend-dot" style="background:#b37d4e"></span>صادر</span>
                </div>
            </div>
            <x-chart.paired-bar :labels="$weekLabels" :inbound="$inboundSeries" :outbound="$outboundSeries" />
        </section>

        <aside class="col-4" style="display:flex; flex-direction:column; gap:1.25rem;">
            <div class="card">
                <div class="card__header" style="margin-bottom:1rem;">
                    <h3 class="card__title" style="font-size:.875rem;"><i class="fa-solid fa-qrcode" style="color:#2a7a5c;"></i> مسح سريع</h3>
                    <a href="#" style="font-size:.75rem; color:#2a7a5c; font-weight:600;">فتح الكاميرا</a>
                </div>
                <div class="qr-box">
                    <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=320&q=60" alt="مسح">
                    <div class="qr-box__frame"></div>
                    <div class="qr-box__scanline"></div>
                </div>
                <p class="card__subtitle" style="text-align:center; margin-top:.75rem;">وجّه الكاميرا نحو بطاقة الشتلة</p>
            </div>

            <div class="card" style="flex:1;">
                <div class="card__header" style="margin-bottom:1rem;">
                    <h3 class="card__title" style="font-size:.875rem;">المراقبة الحية</h3>
                    <span class="live-monitor__status"><span class="live-monitor__pulse"></span>متصل</span>
                </div>
                <div style="display:flex; flex-direction:column; gap:.875rem;">
                    @foreach ($liveMetrics as $metric)
                        <div class="live-monitor__row">
                            <span class="live-monitor__label"><i class="fa-solid {{ $metric['icon'] }}" style="font-size:.75rem; width:1rem; text-align:center;"></i>{{ $metric['label'] }}</span>
                            <span class="live-monitor__value">{{ $metric['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>

@endsection
