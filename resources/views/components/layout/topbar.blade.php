{{-- Generic topbar shell. Pages fill `start` (breadcrumb/title or search)
     and `end` (page actions) via @section('topbar-start') / @section('topbar-end'). --}}
<header class="topbar">
    <div class="topbar__start">
        <button type="button" class="topbar__menu-btn" data-sidebar-toggle aria-label="فتح القائمة">
            <i class="fa-solid fa-bars"></i>
        </button>

        {{ $start ?? '' }}
    </div>

    <div class="topbar__end">
        {{ $end ?? '' }}

        <button type="button" class="topbar__icon-btn" aria-label="الإشعارات">
            <i class="fa-solid fa-bell text-sm"></i>
        </button>

        <x-layout.user-menu :name="$userName ?? 'أحمد الراشد'" :role="$userRole ?? 'مدير المشاتل'" />
    </div>
</header>
