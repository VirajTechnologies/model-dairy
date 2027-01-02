@extends('layouts.admin')
@section('title', 'Retail Shops')
@section('page', 'shops')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Retail Shops</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#shopModal"><i class="ri-add-line align-bottom me-1"></i> Register Shop</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-3 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Active Retailers</p><h4 class="fs-22 fw-semibold mt-3 mb-1">{{ $shopCount }}</h4><span class="text-success">Shops available to all employees</span></div></div></div>
</div>
<div class="card">
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterShopCity">City</label>
                <select id="filterShopCity" class="form-select">
                    <option value="">All Cities</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetShopFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="shopTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Shop ID</th><th>Shop Name & Owner</th><th>City & Address</th><th>Registered By</th><th>Orders</th><th>Total Purchases</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="shopModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('admin.shops.store') }}">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Register Retail Shop</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Shop Name *</label><input name="name" class="form-control" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Owner Name *</label><input name="owner" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Phone Number *</label><input name="phone" class="form-control" required></div>
                </div>
                <div class="mb-3"><label class="form-label">City *</label><input name="city" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Full Address *</label><textarea name="address" class="form-control" rows="3" required></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Register Shop</button></div>
        </form>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  initAjaxDataTable('#shopTable', {
    ajax: @json(route('admin.shops.data')),
    pageLength: 10,
    order: [[0, 'asc']],
    reset: 'resetShopFilters',
    filters: [{ id: 'filterShopCity', name: 'city' }],
    columns: [
      { data: 'shop_code', render: function (data, type) { return type === 'display' ? '<strong>' + escapeHtml(data) + '</strong>' : data; } },
      { data: 'name', render: function (data, type, row) {
          if (type !== 'display') return data;
          return '<strong>' + escapeHtml(data) + '</strong><div class="text-muted fs-12">' + escapeHtml(row.owner) + ' • ' + escapeHtml(row.phone) + '</div>';
        } },
      { data: 'city', render: function (data, type, row) {
          if (type !== 'display') return data;
          return '<strong>' + escapeHtml(data) + '</strong><div class="text-muted fs-12">' + escapeHtml(row.address) + '</div>';
        } },
      { data: 'employee.name', defaultContent: '—', render: function (data, type, row) {
          if (type !== 'display') return data || '';
          if (!row.employee) return '<span class="text-muted">—</span>';
          return '<strong>' + escapeHtml(row.employee.name) + '</strong><div class="text-muted fs-12">' + escapeHtml(row.employee.emp_code) + '</div>';
        } },
      { data: 'orders_count', searchable: false, defaultContent: '0' },
      { data: 'total_spend', searchable: false, defaultContent: '0', render: function (data, type) { return type === 'display' ? '<strong>' + formatINR(data || 0) + '</strong>' : (data || 0); } }
    ]
  });
</script>
@endpush
