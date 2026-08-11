@extends('layouts.app')

@section('title', 'تسجيل مشتل جديد')
@php($activeNav = 'nurseries')

@section('topbar-start')
    <a href="{{ url()->previous() }}" class="btn btn--icon"><i class="fa-solid fa-arrow-right"></i></a>
    <h1>تسجيل مشتل جديد</h1>
@endsection

@section('topbar-end')
    <a href="{{ route('nurseries.index') }}" class="btn btn--ghost">إلغاء</a>
    <button type="submit" form="nursery-form" class="btn btn--primary">حفظ</button>
@endsection

@section('content')
    <form id="nursery-form" method="POST" action="{{ route('entries.nursery.store') }}" style="max-width: 56rem; margin-inline: auto;">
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

        <x-form.actions submit-label="حفظ" :cancel-href="route('nurseries.index')" />
    </form>
@endsection
