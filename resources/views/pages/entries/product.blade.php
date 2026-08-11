@extends('layouts.app')

@section('title', 'تعريف منتج جديد')
@php($activeNav = 'inventory')

@section('topbar-start')
    <a href="{{ url()->previous() }}" class="btn btn--icon"><i class="fa-solid fa-arrow-right"></i></a>
    <h1>تعريف منتج جديد</h1>
@endsection

@section('topbar-end')
    <a href="{{ route('inventory.index') }}" class="btn btn--ghost">إلغاء</a>
    <button type="submit" form="product-form" class="btn btn--primary">حفظ المنتج</button>
@endsection

@section('content')
    <form id="product-form" method="POST" action="{{ route('entries.product.store') }}" style="max-width: 56rem; margin-inline: auto;">
        @csrf

        <x-form.section icon="fa-info-circle" title="المعلومات الأساسية">
            <x-form.input label="اسم المنتج (عربي)" name="name_ar" placeholder="مثال: شتلة زيتون إسباني" />
            <x-form.input label="اسم المنتج (إنجليزي)" name="name_en" dir="ltr" placeholder="Example: Spanish Olive Tree" />
            <x-form.input label="رقم الصنف (SKU)" name="sku" placeholder="مثال: SKU-OLV-001" action="توليد تلقائي" />
            <x-form.select label="التصنيف الرئيسي" name="category_id" :options="$categories" />

            <div style="grid-column: 1 / -1;">
                <x-form.textarea label="الوصف المختصر" name="description" placeholder="أدخل مواصفات المنتج الأساسية..." />
            </div>
        </x-form.section>

        <x-form.section icon="fa-camera" title="صور المنتج" class="form-section__grid--cols-4">
            <x-form.image-upload-grid name="images[]" />
        </x-form.section>

        <x-form.section icon="fa-dna" title="المواصفات الفنية ودورة الحياة" class="form-section__grid--cols-3">
            <x-form.input label="مدة النمو المتوقعة (بالأيام)" name="growth_days" type="number" placeholder="مثال: 120" />
            <x-form.select label="طريقة الري" name="watering_method" :options="$wateringMethods" />
            <x-form.input label="تكرار التسميد (شهرياً)" name="fertilizing_freq" type="number" placeholder="مثال: 1" />
        </x-form.section>

        <x-form.section icon="fa-tag" title="التسعير والوحدات" class="form-section__grid--cols-3">
            <x-form.input label="سعر البيع (تجزئة)" name="retail_price" type="number" placeholder="0.00" />
            <x-form.input label="سعر الجملة" name="wholesale_price" type="number" placeholder="0.00" />
            <x-form.select label="وحدة القياس" name="unit" :options="$units" />
        </x-form.section>

        <x-form.actions submit-label="حفظ المنتج" :cancel-href="route('inventory.index')" />
    </form>
@endsection
