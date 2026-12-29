@extends('layouts.admin')
@section('title', 'Employees')
@section('page', 'employees')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Field Employees & Credentials</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#empModal" onclick="openCreate()"><i class="ri-add-line align-bottom me-1"></i> Create Employee</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-3 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Active Field Staff</p><h4 class="fs-22 fw-semibold mt-3 mb-1">{{ $activeCount }} / {{ $employeeCount }}</h4><span class="text-muted">{{ $printersOnline }} Printers Online</span></div></div></div>
    <div class="col-xl-3 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Today's Total Sales</p><h4 class="fs-22 fw-semibold mt-3 mb-1">{{ inr($todaySales) }}</h4><span class="text-muted">Across all retail shops</span></div></div></div>
    <div class="col-xl-3 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Shops Visited Today</p><h4 class="fs-22 fw-semibold mt-3 mb-1">{{ $visitedToday }} / {{ $shopTotal }}</h4><span class="text-muted">Live visit progress</span></div></div></div>
    <div class="col-xl-3 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Top Performer Today</p><h4 class="fs-20 fw-semibold mt-3 mb-1">{{ $topEmployee?->name ?: '—' }}</h4><span class="text-muted">{{ inr($topEmployee?->today_sales) }} today</span></div></div></div>
</div>
<div class="card">
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterEmployeeStatus">Status</label>
                <select id="filterEmployeeStatus" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetEmployeeFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="empTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Emp ID</th><th>Name & Phone</th><th>App Username</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="empModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" id="empForm" action="{{ route('admin.employees.store') }}">
            @csrf
            <input type="hidden" name="_method" id="empMethod" value="POST">
            <div class="modal-header"><h5 class="modal-title" id="empModalTitle">Create Field Employee</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Full Name *</label><input name="name" id="eName" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Mobile Number *</label><input name="phone" id="ePhone" class="form-control" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">App Login Username *</label><input name="username" id="eUser" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">PIN / Password *</label><input name="pin" id="ePin" class="form-control" value="4829"></div>
                </div>
                <div><label class="form-label">Status</label><select name="status" id="eStatus" class="form-select"><option>Active</option><option>Inactive</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save Employee</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="viewEmpModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Employee Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body" id="viewEmpBody"></div>
            <div class="modal-footer">
                <form method="POST" id="resetPinForm">@csrf<button class="btn btn-soft-warning btn-icon" title="Reset PIN" aria-label="Reset PIN"><i class="ri-key-2-line"></i></button></form>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const employeeToggleBase = @json(url('/admin/employees'));
  const empTable = initAjaxDataTable('#empTable', {
    ajax: @json(route('admin.employees.data')),
    pageLength: 10,
    order: [[0, 'asc']],
    reset: 'resetEmployeeFilters',
    filters: [{ id: 'filterEmployeeStatus', name: 'status' }],
    columns: [
      { data: 'emp_code', render: function (data, type) { return type === 'display' ? '<strong>' + escapeHtml(data) + '</strong>' : data; } },
      { data: 'name', render: function (data, type, row) {
          if (type !== 'display') return data;
          return '<strong>' + escapeHtml(data) + '</strong><div class="text-muted fs-12">' + escapeHtml(row.phone) + '</div>';
        } },
      { data: 'username', render: function (data, type) { return type === 'display' ? '<code>' + escapeHtml(data) + '</code>' : data; } },
      { data: 'status', render: function (data, type) {
          if (type !== 'display') return data;
          const cls = data === 'Active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
          return '<span class="badge ' + cls + '">' + escapeHtml(data) + '</span>';
        } },
      { data: null, orderable: false, searchable: false, className: 'text-nowrap', render: function (data, type, row) {
          return '<button class="btn btn-soft-secondary btn-sm btn-icon js-view-employee" type="button" title="View" aria-label="View"><i class="ri-eye-line"></i></button> ' +
            '<button class="btn btn-soft-primary btn-sm btn-icon js-edit-employee" type="button" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></button> ' +
            statusToggleForm(employeeToggleBase + '/' + row.id + '/toggle', row.status === 'Active') + ' ' +
            '<form class="d-inline" method="POST" action="' + escapeHtml(employeeToggleBase + '/' + row.id) + '" onsubmit="return confirm(\'Delete this employee?\');">' +
            '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken()) + '">' +
            '<input type="hidden" name="_method" value="DELETE">' +
            '<button class="btn btn-soft-danger btn-sm btn-icon" type="submit" title="Delete" aria-label="Delete"><i class="ri-delete-bin-line"></i></button></form>';
        } }
    ]
  });
  jQuery('#empTable').on('click', '.js-view-employee', function () {
    viewEmployee(tableRowData(empTable, this));
  });
  jQuery('#empTable').on('click', '.js-edit-employee', function () {
    editEmployee(tableRowData(empTable, this));
  });
  const empModal = new bootstrap.Modal(document.getElementById('empModal'));
  const viewModal = new bootstrap.Modal(document.getElementById('viewEmpModal'));
  window.openCreate = function () {
    document.getElementById('empModalTitle').textContent = 'Create Field Employee';
    document.getElementById('empForm').action = @json(route('admin.employees.store'));
    document.getElementById('empMethod').value = 'POST';
    document.getElementById('empForm').reset();
    document.getElementById('ePin').value = '4829';
    document.getElementById('ePin').required = true;
  };
  window.editEmployee = function (e) {
    document.getElementById('empModalTitle').textContent = 'Edit Employee (' + e.emp_code + ')';
    document.getElementById('empForm').action = @json(url('/admin/employees')) + '/' + e.id;
    document.getElementById('empMethod').value = 'PUT';
    document.getElementById('eName').value = e.name;
    document.getElementById('ePhone').value = e.phone;
    document.getElementById('eUser').value = e.username;
    document.getElementById('eStatus').value = e.status;
    document.getElementById('ePin').value = '';
    document.getElementById('ePin').required = false;
    empModal.show();
  };
  window.viewEmployee = function (e) {
    document.getElementById('viewEmpBody').innerHTML =
      '<div class="row g-3">' +
      '<div class="col-6"><div class="text-muted fs-12">Employee ID</div><strong>' + escapeHtml(e.emp_code) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Status</div>' + escapeHtml(e.status) + '</div>' +
      '<div class="col-6"><div class="text-muted fs-12">Full Name</div><strong>' + escapeHtml(e.name) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Mobile</div>' + escapeHtml(e.phone) + '</div>' +
      '<div class="col-6"><div class="text-muted fs-12">App Username</div><code>' + escapeHtml(e.username) + '</code></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Shops Visited Today</div><strong>' + (e.visited_today || 0) + '</strong></div>' +
      '<div class="col-6"><div class="text-muted fs-12">Today\'s Sales</div><strong>' + formatINR(e.today_sales || 0) + '</strong></div>' +
      '</div>';
    document.getElementById('resetPinForm').action = @json(url('/admin/employees')) + '/' + e.id + '/reset-pin';
    viewModal.show();
  };
</script>
@endpush
