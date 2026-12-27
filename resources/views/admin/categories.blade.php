@extends('layouts.admin')
@section('title', 'Category Master')
@section('page', 'categories')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Product Category Master</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal" onclick="openCreate()"><i class="ri-add-line align-bottom me-1"></i> Add Category</button>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterCategoryStatus">Status</label>
                <select id="filterCategoryStatus" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetCategoryFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="categoryTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Code</th><th>Category</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" id="categoryForm" action="{{ route('admin.categories.store') }}">
            @csrf
            <input type="hidden" name="_method" id="categoryMethod" value="POST">
            <div class="modal-header"><h5 class="modal-title" id="categoryModalTitle">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Category Name *</label><input name="name" id="categoryName" class="form-control" placeholder="Milk" required></div>
                <div><label class="form-label">Status</label><select name="status" id="categoryStatus" class="form-select"><option>Active</option><option>Inactive</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save Category</button></div>
        </form>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const categoryToggleBase = @json(url('/admin/categories'));
  const categoryTable = initAjaxDataTable('#categoryTable', {
    ajax: @json(route('admin.categories.data')),
    pageLength: 10,
    order: [[0, 'asc']],
    reset: 'resetCategoryFilters',
    filters: [{ id: 'filterCategoryStatus', name: 'status' }],
    columns: [
      { data: 'code', render: function (data, type) { return type === 'display' ? '<strong>' + escapeHtml(data) + '</strong>' : data; } },
      { data: 'name' },
      { data: 'products_count', searchable: false },
      { data: 'status', render: function (data, type) {
          if (type !== 'display') return data;
          const cls = data === 'Active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
          return '<span class="badge ' + cls + '">' + escapeHtml(data) + '</span>';
        } },
      { data: null, orderable: false, searchable: false, className: 'text-nowrap', render: function (data, type, row) {
          return '<button class="btn btn-soft-primary btn-sm btn-icon js-edit-category" type="button" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></button> ' +
            statusToggleForm(categoryToggleBase + '/' + row.id + '/toggle', row.status === 'Active');
        } }
    ]
  });
  jQuery('#categoryTable').on('click', '.js-edit-category', function () {
    editCategory(tableRowData(categoryTable, this));
  });
  window.openCreate = function () {
    document.getElementById('categoryModalTitle').textContent = 'Add Category';
    document.getElementById('categoryForm').action = @json(route('admin.categories.store'));
    document.getElementById('categoryMethod').value = 'POST';
    document.getElementById('categoryForm').reset();
  };
  window.editCategory = function (category) {
    document.getElementById('categoryModalTitle').textContent = 'Edit ' + category.code;
    document.getElementById('categoryForm').action = @json(url('/admin/categories')) + '/' + category.id;
    document.getElementById('categoryMethod').value = 'PUT';
    document.getElementById('categoryName').value = category.name;
    document.getElementById('categoryStatus').value = category.status;
    new bootstrap.Modal(document.getElementById('categoryModal')).show();
  };
</script>
@endpush
