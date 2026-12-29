@extends('layouts.admin')
@section('title', 'Reports & Excel')
@section('page', 'reports')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Reports & Sales Analytics</h4>
            <div class="d-flex gap-2">
                <button class="btn btn-soft-secondary btn-icon" title="Print / PDF" aria-label="Print / PDF" onclick="window.print()"><i class="ri-printer-line"></i></button>
                <a class="btn btn-success" href="{{ route('admin.reports.export', ['tab' => $tab, 'from' => $from, 'to' => $to]) }}">Download Excel (.csv)</a>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs-custom card-header-tabs">
            @foreach (['employee' => 'Employee-wise', 'product' => 'Product-wise', 'shop' => 'Shop-wise', 'date' => 'Date-wise', 'payment' => 'Payment Mode'] as $key => $label)
                <li class="nav-item">
                    <a class="nav-link {{ $tab === $key ? 'active' : '' }}" href="{{ route('admin.reports', ['tab' => $key, 'from' => $from, 'to' => $to]) }}">{{ $label }}</a>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="card-body">
        <form class="d-flex flex-wrap gap-2 align-items-center mb-3" method="GET" action="{{ route('admin.reports') }}">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="date" name="from" class="form-control" value="{{ $from }}" style="max-width:180px;" />
            <span class="text-muted">to</span>
            <input type="date" name="to" class="form-control" value="{{ $to }}" style="max-width:180px;" />
            <button class="btn btn-primary" type="submit">Apply</button>
        </form>
        <div class="table-responsive">
            <table id="reportTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr>@foreach ($report['headers'] as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
                <tbody>
                @forelse ($report['rows'] as $row)
                    <tr>
                        @foreach ($row as $index => $cell)
                            <td>
                                @if ($index === count($row) - 1 && is_numeric($cell))
                                    <strong>{{ inr($cell) }}</strong>
                                @elseif (str_contains($report['headers'][$index] ?? '', '₹') && is_numeric($cell))
                                    {{ inr($cell) }}
                                @else
                                    {{ $cell }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ count($report['headers']) }}" class="text-center text-muted">No data for this period</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>initDataTable('#reportTable', { pageLength: 10 });</script>
@endpush
