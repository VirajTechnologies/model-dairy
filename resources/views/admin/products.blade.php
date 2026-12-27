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
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterCategory">Category</label>
                <select id="filterCategory" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterUnit">Pack / Unit</label>
                <select id="filterUnit" class="form-select">
                    <option value="">All Units</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->name }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterStatus">Stock Status</label>
                <select id="filterStatus" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="In Stock">In Stock</option>
                    <option value="Low Stock">Low Stock</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetProductFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="prodTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>SKU</th><th>Product & Image</th><th>Category</th><th>Pack / Unit</th><th>MRP (₹)</th><th>Selling Price (₹)</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                @foreach ($products as $product)
                    <tr data-category="{{ $product->category }}" data-unit="{{ $product->unit }}" data-status="{{ $product->status }}">
                        <td><strong>{{ $product->sku }}</strong></td>
                        <td><div class="d-flex align-items-center gap-2"><img class="prod-thumb" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"><strong>{{ $product->name }}</strong></div></td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $product->category }}</span></td>
                        <td>{{ $product->unit }}</td>
                        <td>{{ inr($product->mrp) }}</td>
                        <td><strong>{{ inr($product->price) }}</strong></td>
                        <td><span class="badge {{ $product->status === 'In Stock' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">{{ $product->status }}</span></td>
                        <td><button class="btn btn-soft-primary btn-sm btn-icon" type="button" title="Edit" aria-label="Edit" onclick='openEdit(@json($product))'><i class="ri-pencil-line"></i></button></td>
                    </tr>
                @endforeach
                </tbody>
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
                <div class="mb-3"><label class="form-label">Product Name *</label><input id="pName" name="name" class="form-control" required /></div>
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
                        <select id="pUnit" name="unit_id" class="form-select" required>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}{{ $unit->status === 'Inactive' ? ' (Inactive)' : '' }}</option>
                            @endforeach
                        </select>
                        <div class="form-text"><a href="{{ route('admin.units') }}">Add or edit units</a></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">MRP (₹) *</label><input id="pMrp" name="mrp" class="form-control" type="number" min="1" step="0.01" required /></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Selling Price (₹) *</label><input id="pPrice" name="price" class="form-control" type="number" min="1" step="0.01" required /></div>
                </div>
                <div><label class="form-label">Stock Status</label><select id="pStatus" name="status" class="form-select"><option>In Stock</option><option>Low Stock</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save & Sync to Mobile</button></div>
        </form>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const prodTable = initDataTable('#prodTable', { pageLength: 10 });
  const fallback = @json(asset('assets/logo.jpg'));
  bindListFilters('#prodTable', prodTable, {
    reset: 'resetProductFilters',
    fields: [
      { id: 'filterCategory', attr: 'category' },
      { id: 'filterUnit', attr: 'unit' },
      { id: 'filterStatus', attr: 'status' }
    ]
  });
  window.openCreate = function () {
    document.getElementById('modalTitle').textContent = 'Add New Product';
    document.getElementById('prodForm').action = @json(route('admin.products.store'));
    document.getElementById('prodMethod').value = 'POST';
    document.getElementById('prodForm').reset();
    document.getElementById('pImgPreview').src = fallback;
  };
  window.openEdit = function (p) {
    document.getElementById('modalTitle').textContent = 'Edit ' + p.name;
    document.getElementById('prodForm').action = @json(url('/admin/products')) + '/' + p.id;
    document.getElementById('prodMethod').value = 'PUT';
    document.getElementById('pName').value = p.name;
    document.getElementById('pCat').value = p.category_id;
    document.getElementById('pUnit').value = p.unit_id;
    document.getElementById('pMrp').value = p.mrp;
    document.getElementById('pPrice').value = p.price;
    document.getElementById('pStatus').value = p.status;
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
</script>
@endpush
