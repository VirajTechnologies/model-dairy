@extends('layouts.admin')
@section('title', 'Credit & Collections')
@section('page', 'collections')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Credit & Payment Collections</h4>
            <a href="{{ route('admin.collections.export') }}" class="btn btn-success"><i class="ri-download-2-line align-bottom me-1"></i> Export Dues Excel</a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-4 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Total Outstanding Credit</p><h4 class="fs-22 fw-semibold mt-3 mb-1">{{ inr($totalDue) }}</h4><span class="text-warning">{{ $dueShopCount }} shops with pending dues</span></div></div></div>
    <div class="col-xl-4 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Collected Today</p><h4 class="fs-22 fw-semibold mt-3 mb-1">{{ inr($collectedToday) }}</h4><span class="text-muted">Cash & UPI settlements</span></div></div></div>
    <div class="col-xl-4 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Overdue (15+ Days)</p><h4 class="fs-22 fw-semibold mt-3 mb-1 text-danger">{{ inr($overdueAmount) }}</h4><span class="text-danger">{{ $overdueCount }} shop(s) require follow-up</span></div></div></div>
</div>
<div class="card">
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterCreditAging">Aging</label>
                <select id="filterCreditAging" class="form-select">
                    <option value="">All Aging</option>
                    <option value="Current">Current</option>
                    <option value="7+ Days">7+ Days</option>
                    <option value="15+ Days">15+ Days</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetCreditFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="creditTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Shop ID</th><th>Retail Shop & Owner</th><th>Last Payment</th><th>Aging</th><th>Pending Due (₹)</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex align-items-center"><h4 class="card-title mb-0 flex-grow-1">Recent Collections</h4><span class="badge bg-primary-subtle text-primary">Employee settlements</span></div>
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterCollectionFrom">From</label>
                <input type="date" id="filterCollectionFrom" class="form-control" />
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterCollectionTo">To</label>
                <input type="date" id="filterCollectionTo" class="form-control" />
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterCollectionShop">Shop</label>
                <select id="filterCollectionShop" class="form-select">
                    <option value="">All Shops</option>
                    @foreach ($collectionShops as $shopName)
                        <option value="{{ $shopName }}">{{ $shopName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterCollectionBy">Collected By</label>
                <select id="filterCollectionBy" class="form-select">
                    <option value="">All Collectors</option>
                    @foreach ($collectors as $collector)
                        <option value="{{ $collector }}">{{ $collector }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterCollectionMode">Mode</label>
                <select id="filterCollectionMode" class="form-select">
                    <option value="">All Modes</option>
                    <option value="Cash">Cash</option>
                    <option value="UPI">UPI</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetCollectionFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="collectionLogTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Date</th><th>Shop</th><th>Collected By</th><th>Mode</th><th>Amount</th><th>Notes</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  initAjaxDataTable('#creditTable', {
    ajax: @json(route('admin.collections.data')),
    pageLength: 10,
    order: [[4, 'desc']],
    reset: 'resetCreditFilters',
    filters: [{ id: 'filterCreditAging', name: 'aging' }],
    columns: [
      { data: 'shop_code', render: function (data, type) { return type === 'display' ? '<strong>' + escapeHtml(data) + '</strong>' : data; } },
      { data: 'name', render: function (data, type, row) {
          if (type !== 'display') return data;
          return '<strong>' + escapeHtml(data) + '</strong><div class="text-muted fs-12">' + escapeHtml(row.owner) + '</div>';
        } },
      { data: 'last_paid', searchable: false, defaultContent: '—', render: function (data, type) { return type === 'display' ? escapeHtml(data || '—') : (data || ''); } },
      { data: 'aging', searchable: false, render: function (data, type) {
          if (type !== 'display') return data;
          const cls = data === '15+ Days' ? 'bg-danger-subtle text-danger' : (data === '7+ Days' ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary');
          return '<span class="badge ' + cls + '">' + escapeHtml(data) + '</span>';
        } },
      { data: 'credit_due', render: function (data, type) { return type === 'display' ? '<strong>' + formatINR(data) + '</strong>' : data; } }
    ]
  });
  initAjaxDataTable('#collectionLogTable', {
    ajax: @json(route('admin.collections.log-data')),
    pageLength: 10,
    order: [[0, 'desc']],
    language: { emptyTable: 'No collections recorded yet', search: 'Search:', lengthMenu: 'Show _MENU_ entries', processing: 'Loading...' },
    reset: 'resetCollectionFilters',
    filters: [
      { id: 'filterCollectionFrom', name: 'from' },
      { id: 'filterCollectionTo', name: 'to' },
      { id: 'filterCollectionShop', name: 'shop' },
      { id: 'filterCollectionBy', name: 'collector' },
      { id: 'filterCollectionMode', name: 'mode' }
    ],
    columns: [
      { data: 'collected_on', name: 'collected_at' },
      { data: 'shop_name' },
      { data: 'collector', orderable: false },
      { data: 'payment_mode' },
      { data: 'amount', searchable: false, render: function (data, type) { return type === 'display' ? '<strong>' + formatINR(data) + '</strong>' : data; } },
      { data: 'notes', defaultContent: '—', render: function (data, type) { return type === 'display' ? escapeHtml(data || '—') : (data || ''); } }
    ]
  });
</script>
@endpush
