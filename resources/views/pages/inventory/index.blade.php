@extends('layouts.app')

@section('title', 'إدارة المخزون')
@php($activeNav = 'inventory')

@section('topbar-start')
    <h1>إدارة المخزون</h1>
    <div class="topbar__breadcrumb">
        <span class="divider"></span>
        <span>المخزون</span><i class="fa-solid fa-chevron-left"></i><span class="current">دورة حياة النبات</span>
    </div>
@endsection

@section('topbar-end')
    <a href="{{ route('inventory.create') }}" class="btn btn--primary"><i class="fa-solid fa-plus"></i> إضافة شحنة جديدة</a>
@endsection

@section('content')

    <x-ui.filter-bar placeholder="البحث برقم الدفعة أو نوع النبات…">
        <button type="button" class="btn btn--icon"><i class="fa-solid fa-qrcode"></i></button>
        <button type="button" class="btn btn--icon"><i class="fa-solid fa-file-export"></i></button>
    </x-ui.filter-bar>

    <div class="kpi-grid" style="grid-template-columns: 1fr; margin-bottom: 2rem;">
        @foreach ($summaryCards as $card)
            <x-ui.stat-card :icon="$card['icon']" :label="$card['label']" :value="$card['value']" :tone="$card['tone']" />
        @endforeach
    </div>

    <section class="card card--flush">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>رقم الدفعة</th><th>الصنف</th><th>الموقع</th><th>الكمية</th><th>مرحلة النمو</th><th>التاريخ</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($batches as $batch)
                        <tr>
                            <td class="tnum" style="font-weight:600;">{{ $batch['code'] }}</td>
                            <td><x-table.media-cell :image="$batch['image']" :title="$batch['title']" :subtitle="$batch['subtitle']" /></td>
                            <td>
                                <p>{{ $batch['location'] }}</p>
                                <p class="text-sub" style="font-size:.6875rem;">{{ $batch['locationDetail'] }}</p>
                            </td>
                            <td class="tnum" style="font-weight:700; color:#1b5e20;">{{ $batch['qty'] }} <span style="font-size:.625rem; font-weight:400; color:#637a6d;">وحدة</span></td>
                            <td><x-table.progress-cell :label="$batch['stageLabel']" :percent="$batch['stagePercent']" :tone="$batch['tone']" /></td>
                            <td class="text-sub tnum">{{ $batch['date'] }}</td>
                            <td><x-table.row-actions /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-ui.pagination :current-page="$batches->currentPage()" :last-page="$batches->lastPage()" :total="$batches->total()" label="دفعة مخزنة" />
    </section>

@endsection
