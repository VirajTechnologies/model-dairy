@extends('layouts.admin')
@section('title', 'Products & Pricing')
@section('page', 'products')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Product Catalog, Images & Pricing</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#prodModal" onclick="openCreate()"><i class="ri-add-line align-bottom me-1"></i> Add Product</button>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterCategory">Category</label>
                <select id="filterCategory" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterUnit">Pack / Unit</label>
                <select id="filterUnit" class="form-select">
                    <option value="">All Units</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->name }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterStatus">Stock Status</label>
                <select id="filterStatus" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="In Stock">In Stock</option>
                    <option value="Low Stock">Low Stock</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterAvailability">Availability</label>
                <select id="filterAvailability" class="form-select">
                    <option value="">All</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetProductFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="prodTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Order</th><th>SKU</th><th>Product & Image</th><th>Category</th><th>Pack / Unit</th><th>MRP (₹)</th><th>Selling Price (₹)</th><th>Stock</th><th>Availability</th><th>Action</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="prodModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" id="prodForm" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="prodMethod" value="POST">
            <div class="modal-header"><h5 class="modal-title" id="modalTitle">Add New Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="img-preview-box mb-3">
                    <img id="pImgPreview" src="{{ asset('assets/logo.jpg') }}" alt="Preview" />
                    <div class="flex-grow-1">
                        <label class="form-label">Upload Product Photo</label>
                        <input id="pImgFile" name="photo" type="file" accept="image/*" class="form-control" />
                        <input id="pImgUrl" name="image" class="form-control mt-2" type="text" placeholder="Or paste image URL / path..." />
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8 mb-3"><label class="form-label">Product Name *</label><input id="pName" name="name" class="form-control" required /></div>
                    <div class="col-md-4 mb-3"><label class="form-label">Display Order</label><input id="pOrder" name="sort_order" class="form-control" type="number" min="0" value="0" /></div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Category *</label>
                        <select id="pCat" name="category_id" class="form-select" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}{{ $category->status === 'Inactive' ? ' (Inactive)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pack / Unit *</label>
                        <div class="input-group">
                            <select id="pUnit" name="unit_id" class="form-select" required>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }}{{ $unit->status === 'Inactive' ? ' (Inactive)' : '' }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-soft-primary btn-icon" type="button" id="addUnitBtn" title="Add unit" aria-label="Add unit"><i class="ri-add-line"></i></button>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">MRP (₹) *</label><input id="pMrp" name="mrp" class="form-control" type="number" min="1" step="0.01" required /></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Selling Price (₹) *</label><input id="pPrice" name="price" class="form-control" type="number" min="1" step="0.01" required /></div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Stock Status</label><select id="pStatus" name="status" class="form-select"><option>In Stock</option><option>Low Stock</option></select></div>
                    <div class="col-md-6"><label class="form-label">Availability</label><select id="pAvailability" name="availability" class="form-select"><option>Active</option><option>Inactive</option></select></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save & Sync to Mobile</button></div>
        </form>
    </div>
</div>
<div class="modal fade" id="productUnitModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="productUnitForm" action="{{ route('admin.units.store') }}">
            @csrf
            <div class="modal-header"><h5 class="modal-title" id="productUnitModalTitle">Add Unit</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Unit Name *</label><input name="name" id="productUnitName" class="form-control" placeholder="1 kg" required></div>
                <div><label class="form-label">Status</label><select name="status" id="productUnitStatus" class="form-select"><option>Active</option><option>Inactive</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save Unit</button></div>
        </form>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const fallback = @json(asset('assets/logo.jpg'));
  const productToggleBase = @json(url('/admin/products'));
  const unitStoreUrl = @json(route('admin.units.store'));
  let productUnits = @json($units->map(fn ($unit) => ['id' => $unit->id, 'name' => $unit->name, 'status' => $unit->status])->values());
  const prodTable = initAjaxDataTable('#prodTable', {
    ajax: @json(route('admin.products.data')),
    pageLength: 10,
    order: [[0, 'asc']],
    reset: 'resetProductFilters',
    filters: [
      { id: 'filterCategory', name: 'category' },
      { id: 'filterUnit', name: 'unit' },
      { id: 'filterStatus', name: 'status' },
      { id: 'filterAvailability', name: 'availability' }
    ],
    columns: [
      { data: 'sort_order', searchable: false, render: function (data, type) { return type === 'display' ? '<span class="badge bg-light text-dark">' + escapeHtml(data ?? 0) + '</span>' : (data ?? 0); } },
      { data: 'sku', render: function (data, type) { return type === 'display' ? '<strong>' + escapeHtml(data) + '</strong>' : data; } },
      { data: 'name', render: function (data, type, row) {
          if (type !== 'display') return data;
          return '<div class="d-flex align-items-center gap-2"><img class="prod-thumb" src="' + escapeHtml(row.image_url || fallback) + '" alt="' + escapeHtml(data) + '"><strong>' + escapeHtml(data) + '</strong></div>';
        } },
      { data: 'category', render: function (data, type) { return type === 'display' ? '<span class="badge bg-primary-subtle text-primary">' + escapeHtml(data) + '</span>' : data; } },
      { data: 'unit' },
      { data: 'mrp', searchable: false, render: function (data, type) { return type === 'display' ? formatINR(data) : data; } },
      { data: 'price', searchable: false, render: function (data, type) { return type === 'display' ? '<strong>' + formatINR(data) + '</strong>' : data; } },
      { data: 'status', render: function (data, type) {
          if (type !== 'display') return data;
          const cls = data === 'In Stock' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning';
          return '<span class="badge ' + cls + '">' + escapeHtml(data) + '</span>';
        } },
      { data: 'availability', render: function (data, type) {
          if (type !== 'display') return data;
          const cls = data === 'Active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
          return '<span class="badge ' + cls + '">' + escapeHtml(data) + '</span>';
        } },
      { data: null, orderable: false, searchable: false, className: 'text-nowrap', render: function (data, type, row) {
          return '<button class="btn btn-soft-primary btn-sm btn-icon js-edit-product" type="button" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></button> ' +
            statusToggleForm(productToggleBase + '/' + row.id + '/toggle', row.availability === 'Active');
        } }
    ]
  });
  jQuery('#prodTable').on('click', '.js-edit-product', function () {
    openEdit(tableRowData(prodTable, this));
  });
  window.openCreate = function () {
    document.getElementById('modalTitle').textContent = 'Add New Product';
    document.getElementById('prodForm').action = @json(route('admin.products.store'));
    document.getElementById('prodMethod').value = 'POST';
    document.getElementById('prodForm').reset();
    document.getElementById('pOrder').value = '0';
    document.getElementById('pAvailability').value = 'Active';
    document.getElementById('pImgPreview').src = fallback;
  };
  window.openEdit = function (p) {
    document.getElementById('modalTitle').textContent = 'Edit ' + p.name;
    document.getElementById('prodForm').action = @json(url('/admin/products')) + '/' + p.id;
    document.getElementById('prodMethod').value = 'PUT';
    document.getElementById('pName').value = p.name;
    document.getElementById('pOrder').value = p.sort_order ?? 0;
    document.getElementById('pCat').value = p.category_id;
    document.getElementById('pUnit').value = p.unit_id;
    document.getElementById('pMrp').value = p.mrp;
    document.getElementById('pPrice').value = p.price;
    document.getElementById('pStatus').value = p.status;
    document.getElementById('pAvailability').value = p.availability || 'Active';
    document.getElementById('pImgUrl').value = p.image || '';
    document.getElementById('pImgFile').value = '';
    document.getElementById('pImgPreview').src = p.image_url || fallback;
    new bootstrap.Modal(document.getElementById('prodModal')).show();
  };
  document.getElementById('pImgFile').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;
    document.getElementById('pImgPreview').src = URL.createObjectURL(file);
  });
  function unitLabel(unit) {
    return unit.name + (unit.status === 'Inactive' ? ' (Inactive)' : '');
  }
  function refreshUnitSelects(selectedId) {
    const unitSelect = document.getElementById('pUnit');
    const filterSelect = document.getElementById('filterUnit');
    const selectedFilter = filterSelect.value;
    unitSelect.innerHTML = productUnits.map(function (unit) {
      return '<option value="' + unit.id + '">' + escapeHtml(unitLabel(unit)) + '</option>';
    }).join('');
    filterSelect.innerHTML = '<option value="">All Units</option>' + productUnits.map(function (unit) {
      return '<option value="' + escapeHtml(unit.name) + '">' + escapeHtml(unit.name) + '</option>';
    }).join('');
    if (selectedId) unitSelect.value = String(selectedId);
    if ([...filterSelect.options].some(function (option) { return option.value === selectedFilter; })) {
      filterSelect.value = selectedFilter;
    }
  }
  function openProductUnitModal() {
    const form = document.getElementById('productUnitForm');
    form.reset();
    form.action = unitStoreUrl;
    document.getElementById('productUnitStatus').value = 'Active';
    new bootstrap.Modal(document.getElementById('productUnitModal')).show();
  }
  document.getElementById('addUnitBtn').addEventListener('click', openProductUnitModal);
  document.getElementById('productUnitForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const form = e.target;
    const response = await fetch(form.action, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken(),
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: new FormData(form)
    });
    const payload = await response.json().catch(function () { return {}; });
    if (!response.ok) {
      const message = payload.message || (payload.errors ? Object.values(payload.errors)[0][0] : 'Unable to save unit.');
      showAdminToast(message, 'danger');
      return;
    }
    const saved = payload.unit;
    const index = productUnits.findIndex(function (item) { return Number(item.id) === Number(saved.id); });
    if (index >= 0) productUnits[index] = saved;
    else productUnits.push(saved);
    productUnits.sort(function (a, b) { return Number(a.id) - Number(b.id); });
    refreshUnitSelects(saved.id);
    bootstrap.Modal.getInstance(document.getElementById('productUnitModal')).hide();
    showAdminToast(payload.message || 'Unit saved.', 'success');
    if (prodTable) prodTable.ajax.reload(null, false);
  });
</script>
@endpush
