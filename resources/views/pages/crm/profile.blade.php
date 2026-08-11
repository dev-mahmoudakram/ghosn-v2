@extends('layouts.app')

@section('title', 'ملف العميل')
@php($activeNav = 'crm')

@section('topbar-start')
    <a href="{{ route('crm.index') }}" class="btn btn--icon"><i class="fa-solid fa-arrow-right"></i></a>
    <h1>{{ $customer['name'] }}</h1>
@endsection

@section('topbar-end')
    <a href="#" class="btn btn--outline"><i class="fa-solid fa-pen"></i> تعديل</a>
@endsection

@section('content')

    <div class="card" style="margin-bottom: 1.5rem; display:flex; align-items:center; gap:1rem;">
        <img src="{{ $customer['avatar'] }}" alt="{{ $customer['name'] }}" style="width:4rem;height:4rem;border-radius:999px;object-fit:cover;">
        <div>
            <h2 style="margin-bottom:.25rem;">{{ $customer['name'] }}</h2>
            <p class="text-sub" style="font-size:.875rem;">{{ $customer['type'] }} · {{ $customer['phone'] }}</p>
        </div>
    </div>

    <x-ui.tabs :tabs="['overview' => 'نظرة عامة', 'orders' => 'الطلبات', 'notes' => 'ملاحظات']" active="overview">
        <div data-tab-panel id="overview">
            <div class="card">
                <p class="text-sub">بيانات العميل الأساسية تُعرض هنا.</p>
            </div>
        </div>
        <div data-tab-panel id="orders" hidden>
            <div class="card">
                <p class="text-sub">قائمة طلبات العميل تُعرض هنا.</p>
            </div>
        </div>
        <div data-tab-panel id="notes" hidden>
            <div class="card">
                <p class="text-sub">ملاحظات المتابعة تُعرض هنا.</p>
            </div>
        </div>
    </x-ui.tabs>

@endsection
