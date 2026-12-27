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
    <div class="col-xl-4 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Total Outstanding Credit</p><h4 class="fs-22 fw-semibold mt-3 mb-1">{{ inr($totalDue) }}</h4><span class="text-warning">{{ $shops->count() }} shops with pending dues</span></div></div></div>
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
                <tbody>
                @foreach ($shops as $shop)
                    @php $aging = $shop->agingLabel(); @endphp
                    <tr data-aging="{{ $aging }}">
                        <td><strong>{{ $shop->shop_code }}</strong></td>
                        <td><strong>{{ $shop->name }}</strong><div class="text-muted fs-12">{{ $shop->owner }}</div></td>
                        <td>{{ optional($shop->last_paid_on)->format('Y-m-d') ?: '—' }}</td>
                        <td><span class="badge {{ $aging === '15+ Days' ? 'bg-danger-subtle text-danger' : ($aging === '7+ Days' ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary') }}">{{ $aging }}</span></td>
                        <td><strong>{{ inr($shop->credit_due) }}</strong></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex align-items-center"><h4 class="card-title mb-0 flex-grow-1">Recent Collections</h4><span class="badge bg-primary-subtle text-primary">Employee settlements</span></div>
    <div class="card-body">
        @php
            $collectionShops = $collections->pluck('shop.name')->filter()->unique()->sort()->values();
            $collectors = $collections->map(fn ($collection) => $collection->collectorName())->filter()->unique()->sort()->values();
        @endphp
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
                <tbody>
                @foreach ($collections as $collection)
                    <tr data-date="{{ $collection->collected_at->format('Y-m-d') }}" data-shop="{{ $collection->shop?->name }}" data-collector="{{ $collection->collectorName() }}" data-mode="{{ $collection->payment_mode }}">
                        <td>{{ $collection->collected_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $collection->shop?->name }}</td>
                        <td>{{ $collection->collectorName() }}</td>
                        <td>{{ $collection->payment_mode }}</td>
                        <td><strong>{{ inr($collection->amount) }}</strong></td>
                        <td>{{ $collection->notes ?: '—' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const creditTable = initDataTable('#creditTable', { pageLength: 10 });
  bindListFilters('#creditTable', creditTable, {
    reset: 'resetCreditFilters',
    fields: [{ id: 'filterCreditAging', attr: 'aging' }]
  });
  const collectionLogTable = initDataTable('#collectionLogTable', {
    pageLength: 10,
    language: { emptyTable: 'No collections recorded yet' }
  });
  bindListFilters('#collectionLogTable', collectionLogTable, {
    reset: 'resetCollectionFilters',
    fields: [
      { id: 'filterCollectionFrom', attr: 'date', type: 'from' },
      { id: 'filterCollectionTo', attr: 'date', type: 'to' },
      { id: 'filterCollectionShop', attr: 'shop' },
      { id: 'filterCollectionBy', attr: 'collector' },
      { id: 'filterCollectionMode', attr: 'mode' }
    ]
  });
</script>
@endpush
