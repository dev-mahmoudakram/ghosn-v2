@extends('layouts.app')

@section('title', 'تسجيل مورّد جديد')
@php($activeNav = 'crm')

@section('topbar-start')
    <a href="{{ url()->previous() }}" class="btn btn--icon"><i class="fa-solid fa-arrow-right"></i></a>
    <h1>تسجيل مورّد جديد</h1>
@endsection

@section('topbar-end')
    <a href="{{ route('crm.index') }}" class="btn btn--ghost">إلغاء</a>
    <button type="submit" form="supplier-form" class="btn btn--primary">حفظ</button>
@endsection

@section('content')
    <form id="supplier-form" method="POST" action="{{ route('entries.supplier.store') }}" style="max-width: 56rem; margin-inline: auto;">
        @csrf

        <x-form.section icon="fa-circle-info" title="البيانات الأساسية">
            @foreach ($fields as $field)
                @if ($field['type'] === 'select')
                    <x-form.select :label="$field['label']" :name="$field['name']" :options="$field['options']" />
                @else
                    <x-form.input :label="$field['label']" :name="$field['name']" :type="$field['type']" :placeholder="$field['placeholder'] ?? ''" />
                @endif
            @endforeach
        </x-form.section>

        <x-form.actions submit-label="حفظ" :cancel-href="route('crm.index')" />
    </form>
@endsection
