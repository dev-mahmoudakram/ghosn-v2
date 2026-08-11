@props(['name' => 'أحمد الراشد', 'role' => 'مدير المشاتل', 'avatar' => 'https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-4.jpg'])

<div class="dropdown" data-dropdown style="position: relative;">
    <button type="button" data-dropdown-trigger style="display:flex; align-items:center; gap:.5rem;">
        <img src="{{ $avatar }}" alt="{{ $name }}" style="width:2rem;height:2rem;border-radius:999px;object-fit:cover;">
        <span class="hide-sm" style="line-height:1.2; text-align:start;">
            <span style="display:block; font-size:.75rem; font-weight:600;">{{ $name }}</span>
            <span style="display:block; font-size:.6875rem; color:#637a6d;">{{ $role }}</span>
        </span>
        <i class="fa-solid fa-chevron-down" style="font-size:.625rem; color:#637a6d;"></i>
    </button>

    <div data-dropdown-menu class="dropdown-menu">
        <a href="#">الملف الشخصي</a>
        <a href="{{ url('/logout') }}">تسجيل الخروج</a>
    </div>
</div>
