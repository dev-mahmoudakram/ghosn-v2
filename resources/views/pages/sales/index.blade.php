@extends('layouts.app')

@section('title', 'المبيعات')
@php($activeNav = 'sales')

@section('topbar-start')
    <h1>المبيعات</h1>
@endsection

@section('topbar-end')
    @if ('entries.sales-order.create' !== '')
        <a href="{{ route('entries.sales-order.create') }}" class="btn btn--primary"><i class="fa-solid fa-plus"></i> إضافة جديد</a>
    @endif
@endsection

@section('content')

    <x-ui.filter-bar placeholder="بحث…" />

    <section class="card card--flush">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        @foreach ($columns as $col)<th>{{ $col }}</th>@endforeach
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            @foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach
                            <td><x-table.row-actions /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-ui.pagination :current-page="1" :last-page="1" :total="count($rows)" />
    </section>

@endsection
