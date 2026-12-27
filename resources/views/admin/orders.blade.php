@extends('layouts.admin')
@section('title', 'Orders & Receipts')
@section('page', 'orders')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Centralized Orders & Receipt History</h4>
            <a href="{{ route('admin.orders.export') }}" class="btn btn-success"><i class="ri-download-2-line align-bottom me-1"></i> Download Orders Excel</a>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterOrderFrom">From</label>
                <input type="date" id="filterOrderFrom" class="form-control" />
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterOrderTo">To</label>
                <input type="date" id="filterOrderTo" class="form-control" />
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterOrderShop">Shop</label>
                <select id="filterOrderShop" class="form-select">
                    <option value="">All Shops</option>
                    @foreach ($orderShops as $shopName)
                        <option value="{{ $shopName }}">{{ $shopName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterOrderEmployee">Employee</label>
                <select id="filterOrderEmployee" class="form-select">
                    <option value="">All Employees</option>
                    @foreach ($orderEmployees as $employeeName)
                        <option value="{{ $employeeName }}">{{ $employeeName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterOrderPayment">Payment</label>
                <select id="filterOrderPayment" class="form-select">
                    <option value="">All Modes</option>
                    <option value="Cash">Cash</option>
                    <option value="UPI">UPI</option>
                    <option value="Credit">Credit</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <label class="form-label" for="filterOrderStatus">Status</label>
                <select id="filterOrderStatus" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Voided">Voided</option>
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetOrderFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="ordTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Receipt #</th><th>Date & Time</th><th>Retail Shop</th><th>Field Employee</th><th>Items</th><th>Payment</th><th>Total (₹)</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex align-items-center"><h4 class="card-title mb-0 flex-grow-1">Recent Admin Audit Trail</h4><span class="badge bg-primary-subtle text-primary">Activity Log</span></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead><tr><th>Time</th><th>Admin</th><th>Action</th><th>Target</th><th>Details</th></tr></thead>
                <tbody>
                @foreach ($auditLogs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $log->actor }}</td>
                        <td><span class="badge bg-warning-subtle text-warning">{{ $log->action }}</span></td>
                        <td><strong>{{ $log->target }}</strong></td>
                        <td>{{ $log->detail }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="voidModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" id="voidForm">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Void / Cancel Receipt</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Receipt Number</label><input id="voidReceiptNo" class="form-control" readonly></div>
                <div><label class="form-label">Reason for Voiding *</label><input name="reason" class="form-control" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger">Confirm Void</button></div>
        </form>
    </div>
</div>
<div class="modal fade" id="receiptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Thermal Receipt Copy</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><div id="receiptBody" class="receipt-preview"></div></div>
            <div class="modal-footer"><button class="btn btn-primary btn-icon" title="Print" aria-label="Print" onclick="window.print()"><i class="ri-printer-line"></i></button><button class="btn btn-light" data-bs-dismiss="modal">Close</button></div>
        </div>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const ordTable = initAjaxDataTable('#ordTable', {
    ajax: @json(route('admin.orders.data')),
    pageLength: 10,
    order: [[1, 'desc']],
    reset: 'resetOrderFilters',
    filters: [
      { id: 'filterOrderFrom', name: 'from' },
      { id: 'filterOrderTo', name: 'to' },
      { id: 'filterOrderShop', name: 'shop' },
      { id: 'filterOrderEmployee', name: 'employee' },
      { id: 'filterOrderPayment', name: 'payment' },
      { id: 'filterOrderStatus', name: 'status' }
    ],
    columns: [
      { data: 'receipt_no', render: function (data, type) { return type === 'display' ? '<strong class="text-primary">' + escapeHtml(data) + '</strong>' : data; } },
      { data: 'created_at', render: function (data, type) {
          if (type !== 'display' || !data) return data;
          return String(data).replace('T', ' ').slice(0, 16);
        } },
      { data: 'shop_name', render: function (data, type) { return type === 'display' ? '<strong>' + escapeHtml(data) + '</strong>' : data; } },
      { data: 'employee_name' },
      { data: 'items_count', searchable: false, render: function (data, type) { return type === 'display' ? escapeHtml(data) + ' items' : data; } },
      { data: 'payment_mode', render: function (data, type) { return type === 'display' ? '<span class="badge bg-primary-subtle text-primary">' + escapeHtml(data) + '</span>' : data; } },
      { data: 'total', searchable: false, render: function (data, type) { return type === 'display' ? '<strong>' + formatINR(data) + '</strong>' : data; } },
      { data: 'status', render: function (data, type) {
          if (type !== 'display') return data;
          const cls = data === 'Voided' ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
          return '<span class="badge ' + cls + '">' + escapeHtml(data) + '</span>';
        } },
      { data: null, orderable: false, searchable: false, className: 'text-nowrap', render: function (data, type, row) {
          let html = '<button class="btn btn-soft-secondary btn-sm btn-icon js-view-order" type="button" title="View" aria-label="View"><i class="ri-eye-line"></i></button>';
          if (row.status !== 'Voided') {
            html += ' <button class="btn btn-soft-danger btn-sm btn-icon js-void-order" type="button" title="Void" aria-label="Void"><i class="ri-close-circle-line"></i></button>';
          }
          return html;
        } }
    ]
  });
  jQuery('#ordTable').on('click', '.js-view-order', function () {
    viewReceipt(tableRowData(ordTable, this));
  });
  jQuery('#ordTable').on('click', '.js-void-order', function () {
    const row = tableRowData(ordTable, this);
    openVoid(row.id, row.receipt_no);
  });
  window.openVoid = function (id, receipt) {
    document.getElementById('voidForm').action = @json(url('/admin/orders')) + '/' + id + '/void';
    document.getElementById('voidReceiptNo').value = receipt;
    new bootstrap.Modal(document.getElementById('voidModal')).show();
  };
  window.viewReceipt = function (o) {
    const items = (o.items || []).map(function (item) {
      return '<div>' + escapeHtml(item.product_name) + ' x ' + escapeHtml(item.qty) + ' ... ' + formatINR(item.amount) + '</div>';
    }).join('');
    document.getElementById('receiptBody').innerHTML =
      '<div class="text-center"><strong>KOTHA\'S PHANI</strong><br/>It\'s A Brand • Field Distribution<br/>------------------------------</div>' +
      '<div>Receipt: <strong>' + escapeHtml(o.receipt_no) + '</strong></div>' +
      '<div>Shop: ' + escapeHtml(o.shop ? o.shop.name : (o.shop_name || '')) + '</div>' +
      '<div>Employee: ' + escapeHtml(o.employee ? o.employee.name : (o.employee_name || '')) + '</div>' +
      '<div>------------------------------</div>' + items +
      '<div>------------------------------</div>' +
      '<div><strong>TOTAL (' + escapeHtml(o.payment_mode) + '): ' + formatINR(o.total) + '</strong></div>';
    new bootstrap.Modal(document.getElementById('receiptModal')).show();
  };
</script>
@endpush
