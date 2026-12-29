@extends('layouts.admin')
@section('title', 'Retail Shops')
@section('page', 'shops')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Retail Shops</h4>
            <button class="btn btn-primary" onclick="openCreateShop()"><i class="ri-add-line align-bottom me-1"></i> Register Shop</button>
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
                <thead><tr><th>Shop ID</th><th>Shop Name & Owner</th><th>City & Address</th><th>Orders</th><th>Total Purchases</th><th>Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="shopModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" id="shopForm" action="{{ route('admin.shops.store') }}">
            @csrf
            <input type="hidden" name="_method" id="shopMethod" value="POST">
            <div class="modal-header"><h5 class="modal-title" id="shopModalTitle">Register Retail Shop</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Shop Name *</label><input name="name" id="sName" class="form-control" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Owner Name *</label><input name="owner" id="sOwner" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Phone Number *</label><input name="phone" id="sPhone" class="form-control" required></div>
                </div>
                <div class="mb-3"><label class="form-label">City *</label><input name="city" id="sCity" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Full Address *</label><textarea name="address" id="sAddress" class="form-control" rows="3" required></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" id="shopSubmitBtn">Register Shop</button></div>
        </form>
    </div>
</div>
<div class="modal fade" id="viewShopModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Shop Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body" id="viewShopBody"></div>
            <div class="modal-footer"><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button></div>
        </div>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const shopActionBase = @json(url('/admin/shops'));
  const shopTable = initAjaxDataTable('#shopTable', {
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
      { data: 'orders_count', searchable: false, defaultContent: '0' },
      { data: 'total_spend', searchable: false, defaultContent: '0', render: function (data, type) { return type === 'display' ? '<strong>' + formatINR(data || 0) + '</strong>' : (data || 0); } },
      { data: null, orderable: false, searchable: false, className: 'text-nowrap', render: function (data, type, row) {
          return '<button class="btn btn-soft-secondary btn-sm btn-icon js-view-shop" type="button" title="View" aria-label="View"><i class="ri-eye-line"></i></button> ' +
            '<button class="btn btn-soft-primary btn-sm btn-icon js-edit-shop" type="button" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></button> ' +
            '<form class="d-inline" method="POST" action="' + escapeHtml(shopActionBase + '/' + row.id) + '" onsubmit="return confirm(\'Delete this shop?\');">' +
            '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken()) + '">' +
            '<input type="hidden" name="_method" value="DELETE">' +
            '<button class="btn btn-soft-danger btn-sm btn-icon" type="submit" title="Delete" aria-label="Delete"><i class="ri-delete-bin-line"></i></button></form>';
        } }
    ]
  });

  const shopModal = new bootstrap.Modal(document.getElementById('shopModal'));
  const viewShopModal = new bootstrap.Modal(document.getElementById('viewShopModal'));

  jQuery('#shopTable').on('click', '.js-view-shop', function () {
    const s = tableRowData(shopTable, this);
    document.getElementById('viewShopBody').innerHTML =
      '<div class="row g-3">' +
      '<div class="col-6"><div class="text-muted fs-12">Shop ID</div><strong>' + escapeHtml(s.shop_code) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">City</div><strong>' + escapeHtml(s.city) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Shop Name</div><strong>' + escapeHtml(s.name) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Owner</div><strong>' + escapeHtml(s.owner) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Phone</div><strong>' + escapeHtml(s.phone) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Credit Due</div><strong>' + formatINR(s.credit_due || 0) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Confirmed Orders</div><strong>' + (s.orders_count || 0) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Total Purchases</div><strong>' + formatINR(s.total_spend || 0) + '</strong></div>' +
      '<div class="col-12"><div class="text-muted fs-12">Address</div><div>' + escapeHtml(s.address) + '</div></div>' +
      '</div>';
    viewShopModal.show();
  });

  jQuery('#shopTable').on('click', '.js-edit-shop', function () {
    const s = tableRowData(shopTable, this);
    document.getElementById('shopModalTitle').textContent = 'Edit Shop (' + s.shop_code + ')';
    document.getElementById('shopSubmitBtn').textContent = 'Save Changes';
    document.getElementById('shopForm').action = shopActionBase + '/' + s.id;
    document.getElementById('shopMethod').value = 'PUT';
    document.getElementById('sName').value = s.name || '';
    document.getElementById('sOwner').value = s.owner || '';
    document.getElementById('sPhone').value = s.phone || '';
    document.getElementById('sCity').value = s.city || '';
    document.getElementById('sAddress').value = s.address || '';
    shopModal.show();
  });

  window.openCreateShop = function () {
    document.getElementById('shopModalTitle').textContent = 'Register Retail Shop';
    document.getElementById('shopSubmitBtn').textContent = 'Register Shop';
    document.getElementById('shopForm').action = @json(route('admin.shops.store'));
    document.getElementById('shopMethod').value = 'POST';
    document.getElementById('shopForm').reset();
    shopModal.show();
  };
</script>
@endpush
