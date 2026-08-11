@props(['active' => ''])

@php
$links = [
    'dashboard'   => ['label' => 'لوحة التحكم',   'icon' => 'fa-border-all',        'route' => 'dashboard'],
    'nurseries'   => ['label' => 'المشاتل',        'icon' => 'fa-warehouse',         'route' => 'nurseries.index'],
    'inventory'   => ['label' => 'المخزون',        'icon' => 'fa-boxes-stacked',     'route' => 'inventory.index'],
    'crm'         => ['label' => 'إدارة العملاء',  'icon' => 'fa-handshake-simple',  'route' => 'crm.index'],
    'sales'       => ['label' => 'المبيعات',       'icon' => 'fa-receipt',           'route' => 'sales.index'],
    'procurement' => ['label' => 'المشتريات',      'icon' => 'fa-truck-ramp-box',    'route' => 'procurement.index'],
    'reports'     => ['label' => 'التقارير',       'icon' => 'fa-chart-column',      'route' => null],
];
@endphp

<aside class="sidebar" data-sidebar>
    <div class="sidebar__brand">
        <div class="sidebar__brand-icon"><i class="fa-solid fa-seedling"></i></div>
        <div>
            <p class="sidebar__brand-name">غصن التنمية</p>
            <p class="sidebar__brand-sub">Ghosn Al Tanmiya</p>
        </div>
    </div>

    <nav class="sidebar__nav">
        @foreach ($links as $key => $link)
            <a href="{{ $link['route'] ? route($link['route']) : '#' }}"
               class="sidebar__link {{ $active === $key ? 'is-active' : '' }}">
                <i class="fa-solid {{ $link['icon'] }}"></i> {{ $link['label'] }}
            </a>
        @endforeach
    </nav>

    @hasSection('sidebar-widget')
        <div class="sidebar__project">
            @yield('sidebar-widget')
        </div>
    @endif

    @hasSection('sidebar-capacity')
        @yield('sidebar-capacity')
    @else
        <div class="sidebar__widget">
            <p class="sidebar__widget-title">سعة المستودع</p>
            <div class="sidebar__widget-track">
                <div class="sidebar__widget-fill" style="width: 72%"></div>
            </div>
            <p class="sidebar__widget-caption tnum">72% ممتلئ · 28% متبقي</p>
        </div>
    @endif
</aside>
