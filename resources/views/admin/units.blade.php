@extends('layouts.admin')
@section('title', 'Unit Master')
@section('page', 'units')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Product Unit Master</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#unitModal" onclick="openCreate()"><i class="ri-add-line align-bottom me-1"></i> Add Unit</button>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterUnitStatus">Status</label>
                <select id="filterUnitStatus" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetUnitFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="unitTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Code</th><th>Unit</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="unitModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" id="unitForm" action="{{ route('admin.units.store') }}">
            @csrf
            <input type="hidden" name="_method" id="unitMethod" value="POST">
            <div class="modal-header"><h5 class="modal-title" id="unitModalTitle">Add Unit</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Unit Name *</label><input name="name" id="unitName" class="form-control" placeholder="1 kg" required></div>
                <div><label class="form-label">Status</label><select name="status" id="unitStatus" class="form-select"><option>Active</option><option>Inactive</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save Unit</button></div>
        </form>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const unitToggleBase = @json(url('/admin/units'));
  const unitTable = initAjaxDataTable('#unitTable', {
    ajax: @json(route('admin.units.data')),
    pageLength: 10,
    order: [[0, 'asc']],
    reset: 'resetUnitFilters',
    filters: [{ id: 'filterUnitStatus', name: 'status' }],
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
          return '<button class="btn btn-soft-primary btn-sm btn-icon js-edit-unit" type="button" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></button> ' +
            statusToggleForm(unitToggleBase + '/' + row.id + '/toggle', row.status === 'Active');
        } }
    ]
  });
  jQuery('#unitTable').on('click', '.js-edit-unit', function () {
    editUnit(tableRowData(unitTable, this));
  });
  window.openCreate = function () {
    document.getElementById('unitModalTitle').textContent = 'Add Unit';
    document.getElementById('unitForm').action = @json(route('admin.units.store'));
    document.getElementById('unitMethod').value = 'POST';
    document.getElementById('unitForm').reset();
  };
  window.editUnit = function (unit) {
    document.getElementById('unitModalTitle').textContent = 'Edit ' + unit.code;
    document.getElementById('unitForm').action = @json(url('/admin/units')) + '/' + unit.id;
    document.getElementById('unitMethod').value = 'PUT';
    document.getElementById('unitName').value = unit.name;
    document.getElementById('unitStatus').value = unit.status;
    new bootstrap.Modal(document.getElementById('unitModal')).show();
  };
</script>
@endpush
