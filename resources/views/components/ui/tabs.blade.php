{{-- Usage:
<x-ui.tabs :tabs="['profile' => 'الملف', 'orders' => 'الطلبات']" active="profile">
    <div data-tab-panel id="profile">...</div>
    <div data-tab-panel id="orders" hidden>...</div>
</x-ui.tabs>
--}}
@props(['tabs' => [], 'active' => null])

@php $active = $active ?? array_key_first($tabs); @endphp

<nav class="tabs" data-tabs>
    @foreach ($tabs as $key => $label)
        <a href="#{{ $key }}" data-tab-link data-target="#{{ $key }}"
           class="tabs__link {{ $key === $active ? 'is-active' : '' }}">{{ $label }}</a>
    @endforeach
</nav>

{{ $slot }}
