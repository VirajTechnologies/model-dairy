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
                <tbody>
                @foreach ($units as $unit)
                    <tr data-status="{{ $unit->status }}">
                        <td><strong>{{ $unit->code }}</strong></td>
                        <td>{{ $unit->name }}</td>
                        <td>{{ $unit->products_count }}</td>
                        <td><span class="badge {{ $unit->status === 'Active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">{{ $unit->status }}</span></td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft-primary btn-sm btn-icon" type="button" title="Edit" aria-label="Edit" onclick='editUnit(@json($unit))'><i class="ri-pencil-line"></i></button>
                            <form class="d-inline" method="POST" action="{{ route('admin.units.toggle', $unit) }}">@csrf<button class="btn btn-soft-warning btn-sm btn-icon" title="{{ $unit->status === 'Active' ? 'Deactivate' : 'Activate' }}" aria-label="{{ $unit->status === 'Active' ? 'Deactivate' : 'Activate' }}"><i class="{{ $unit->status === 'Active' ? 'ri-toggle-fill' : 'ri-toggle-line' }}"></i></button></form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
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
  const unitTable = initDataTable('#unitTable', { pageLength: 10 });
  bindListFilters('#unitTable', unitTable, {
    reset: 'resetUnitFilters',
    fields: [{ id: 'filterUnitStatus', attr: 'status' }]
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
