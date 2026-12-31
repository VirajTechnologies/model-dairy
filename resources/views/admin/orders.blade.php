@extends('layouts.admin')
@section('title', 'Orders & Receipts')
@section('page', 'orders')
@push('head')
@include('admin.partials.datatables')
<style>
  .rc-center { text-align: center; }
  .rc-divider { border-top: 1px dashed #cbd5e1; margin: 6px 0; }
  .rc-row { display: flex; justify-content: space-between; gap: 6px; }
</style>
@endpush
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
<div class="modal fade" id="editOrderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" method="POST" id="editOrderForm">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Order <span id="editOrderReceipt" class="text-primary"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <label class="form-label">Retail Shop</label>
                        <input id="editOrderShop" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Employee</label>
                        <input id="editOrderEmp" class="form-control" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Payment Mode *</label>
                        <select name="payment_mode" id="editOrderPayment" class="form-select" required>
                            <option value="Cash">Cash</option>
                            <option value="UPI">UPI</option>
                            <option value="Credit">Credit</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive mb-2">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th style="width:95px;">Rate (₹)</th>
                                <th style="width:105px;">Qty</th>
                                <th style="width:110px;">Amount (₹)</th>
                                <th style="width:52px;"></th>
                            </tr>
                        </thead>
                        <tbody id="editOrderItemsBody"></tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
                    <select id="addOrderProductSelect" class="form-select" style="max-width:280px;">
                        <option value="">+ Add another product...</option>
                        @foreach ($products as $prod)
                            <option value="{{ $prod->id }}" data-name="{{ $prod->name }}" data-price="{{ (float) $prod->price }}">{{ $prod->name }} ({{ inr($prod->price) }})</option>
                        @endforeach
                    </select>
                    <button type="button" id="addOrderProductBtn" class="btn btn-soft-primary btn-sm">Add Item</button>
                    <div class="ms-auto fs-15 fw-bold">Total: <span id="editOrderGrandTotal" class="text-primary">₹0</span></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="receiptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Thermal Receipt Copy</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><div id="receiptBody" class="receipt-preview"></div></div>
            <div class="modal-footer"><button type="button" class="btn btn-primary btn-icon" title="Print" aria-label="Print" onclick="printReceiptOnly()"><i class="ri-printer-line"></i></button><button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button></div>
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
            html += ' <button class="btn btn-soft-primary btn-sm btn-icon js-edit-order" type="button" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></button>';
            html += ' <button class="btn btn-soft-danger btn-sm btn-icon js-void-order" type="button" title="Void" aria-label="Void"><i class="ri-close-circle-line"></i></button>';
          }
          return html;
        } }
    ]
  });
  jQuery('#ordTable').on('click', '.js-view-order', function () {
    viewReceipt(tableRowData(ordTable, this));
  });
  jQuery('#ordTable').on('click', '.js-edit-order', function () {
    openEditOrder(tableRowData(ordTable, this));
  });
  jQuery('#ordTable').on('click', '.js-void-order', function () {
    const row = tableRowData(ordTable, this);
    openVoid(row.id, row.receipt_no);
  });

  const editOrderModal = new bootstrap.Modal(document.getElementById('editOrderModal'));
  let editItemsState = [];

  function renderEditOrderItems() {
    const tbody = document.getElementById('editOrderItemsBody');
    let grand = 0;
    tbody.innerHTML = editItemsState.map((item, idx) => {
      const amt = item.qty * item.rate;
      grand += amt;
      return `<tr>
        <td>
          <strong>${escapeHtml(item.name)}</strong>
          <input type="hidden" name="items[${idx}][product_id]" value="${item.product_id}">
        </td>
        <td>${formatINR(item.rate)}</td>
        <td><input type="number" min="1" class="form-control form-control-sm js-edit-qty" data-idx="${idx}" name="items[${idx}][qty]" value="${item.qty}" required></td>
        <td><strong>${formatINR(amt)}</strong></td>
        <td class="text-center"><button type="button" class="btn btn-soft-danger btn-sm btn-icon js-remove-edit-item" data-idx="${idx}" title="Remove"><i class="ri-delete-bin-line"></i></button></td>
      </tr>`;
    }).join('');
    document.getElementById('editOrderGrandTotal').textContent = formatINR(grand);
  }

  document.getElementById('editOrderItemsBody').addEventListener('input', (e) => {
    const inp = e.target.closest('.js-edit-qty');
    if (!inp) return;
    const idx = Number(inp.dataset.idx);
    editItemsState[idx].qty = Math.max(1, parseInt(inp.value || '1', 10));
    renderEditOrderItems();
  });

  document.getElementById('editOrderItemsBody').addEventListener('click', (e) => {
    const btn = e.target.closest('.js-remove-edit-item');
    if (!btn) return;
    if (editItemsState.length <= 1) {
      alert('Order must have at least 1 item.');
      return;
    }
    editItemsState.splice(Number(btn.dataset.idx), 1);
    renderEditOrderItems();
  });

  document.getElementById('addOrderProductBtn').addEventListener('click', () => {
    const sel = document.getElementById('addOrderProductSelect');
    const opt = sel.options[sel.selectedIndex];
    if (!sel.value) return;
    const pid = Number(sel.value);
    const existing = editItemsState.find((i) => i.product_id === pid);
    if (existing) {
      existing.qty += 1;
    } else {
      editItemsState.push({
        product_id: pid,
        name: opt.getAttribute('data-name'),
        rate: parseFloat(opt.getAttribute('data-price') || '0'),
        qty: 1
      });
    }
    sel.value = '';
    renderEditOrderItems();
  });

  window.openEditOrder = function (o) {
    document.getElementById('editOrderForm').action = @json(url('/admin/orders')) + '/' + o.id;
    document.getElementById('editOrderReceipt').textContent = '#' + o.receipt_no;
    document.getElementById('editOrderShop').value = o.shop ? o.shop.name : (o.shop_name || '');
    document.getElementById('editOrderEmp').value = o.employee ? o.employee.name : (o.employee_name || '');
    document.getElementById('editOrderPayment').value = o.payment_mode || 'Cash';
    editItemsState = (o.items || []).map((item) => ({
      product_id: Number(item.product_id),
      name: item.product_name,
      rate: parseFloat(item.rate),
      qty: parseInt(item.qty, 10)
    }));
    renderEditOrderItems();
    editOrderModal.show();
  };
  window.openVoid = function (id, receipt) {
    document.getElementById('voidForm').action = @json(url('/admin/orders')) + '/' + id + '/void';
    document.getElementById('voidReceiptNo').value = receipt;
    new bootstrap.Modal(document.getElementById('voidModal')).show();
  };
  @php
    $receiptCompany = [
      'name' => $companySettings['company_name'] ?? 'KP Vijaya Foods',
      'tagline' => $companySettings['tagline'] ?? '',
      'gstin' => $companySettings['gstin'] ?? '',
      'footer' => $companySettings['footer_note'] ?? 'Thank you for your business!',
    ];
  @endphp
  const receiptCompany = @json($receiptCompany);

  window.printReceiptOnly = function () {
    const content = document.getElementById('receiptBody').innerHTML;
    const frame = document.createElement('iframe');
    frame.style.position = 'fixed';
    frame.style.right = '0';
    frame.style.bottom = '0';
    frame.style.width = '0';
    frame.style.height = '0';
    frame.style.border = '0';
    document.body.appendChild(frame);

    const doc = frame.contentWindow.document;
    doc.open();
    doc.write(
      '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Receipt</title>' +
      '<style>' +
      '@page { margin: 4mm; }' +
      'body { font-family: "Courier New", Courier, monospace; font-size: 12px; color: #000; margin: 0; padding: 4px; width: 58mm; }' +
      '.rc-center { text-align: center; }' +
      '.rc-divider { border-top: 1px dashed #000; margin: 6px 0; }' +
      '.rc-row { display: flex; justify-content: space-between; gap: 6px; }' +
      '</style></head><body>' + content + '</body></html>'
    );
    doc.close();

    frame.contentWindow.focus();
    setTimeout(() => {
      frame.contentWindow.print();
      setTimeout(() => frame.remove(), 1000);
    }, 150);
  };

  window.viewReceipt = function (o) {
    const items = (o.items || []).map(function (item) {
      return '<div class="rc-row">' +
        '<span style="flex:2;">' + escapeHtml(item.product_name) + '</span>' +
        '<span style="width:28px; text-align:right;">' + escapeHtml(item.qty) + '</span>' +
        '<span style="width:38px; text-align:right;">' + escapeHtml(parseInt(item.rate, 10)) + '</span>' +
        '<span style="width:48px; text-align:right;">' + escapeHtml(parseInt(item.amount, 10)) + '</span>' +
        '</div>';
    }).join('');
    const dt = o.created_at ? String(o.created_at).replace('T', ' ').slice(0, 16) : '';
    const shopName = o.shop ? o.shop.name : (o.shop_name || '');
    const shopCity = o.shop && o.shop.city ? o.shop.city : '';
    const empName = o.employee ? o.employee.name : (o.employee_name || '');

    document.getElementById('receiptBody').innerHTML =
      '<div class="rc-center text-center">' +
        '<div style="font-size:15px; font-weight:800;">' + escapeHtml(receiptCompany.name) + '</div>' +
        (receiptCompany.tagline ? '<div>' + escapeHtml(receiptCompany.tagline) + '</div>' : '') +
        (receiptCompany.gstin ? '<div>GSTIN: ' + escapeHtml(receiptCompany.gstin) + '</div>' : '') +
      '</div>' +
      '<div class="rc-divider"></div>' +
      '<div class="rc-row d-flex justify-content-between"><span>Receipt:</span><strong>#' + escapeHtml(o.receipt_no) + '</strong></div>' +
      '<div class="rc-row d-flex justify-content-between"><span>Date:</span><span>' + escapeHtml(dt) + '</span></div>' +
      '<div class="rc-row d-flex justify-content-between"><span>Emp:</span><span>' + escapeHtml(empName) + '</span></div>' +
      '<div class="rc-divider"></div>' +
      '<div><strong>Shop:</strong> ' + escapeHtml(shopName) + '</div>' +
      (shopCity ? '<div>' + escapeHtml(shopCity) + '</div>' : '') +
      '<div class="rc-divider"></div>' +
      '<div class="rc-row d-flex justify-content-between" style="font-weight:700;">' +
        '<span style="flex:2;">Item</span>' +
        '<span style="width:28px; text-align:right;">Qty</span>' +
        '<span style="width:38px; text-align:right;">Rate</span>' +
        '<span style="width:48px; text-align:right;">Amt</span>' +
      '</div>' +
      '<div class="rc-divider"></div>' +
      items +
      '<div class="rc-divider"></div>' +
      '<div class="rc-row d-flex justify-content-between"><span>Total Units:</span><span>' + escapeHtml(o.units_count ?? '') + '</span></div>' +
      '<div class="rc-row d-flex justify-content-between" style="font-size:14px; font-weight:800; margin-top:4px;"><span>GRAND TOTAL:</span><span>' + formatINR(o.total) + '</span></div>' +
      '<div class="rc-divider"></div>' +
      '<div class="rc-center text-center">' +
        '<div>Payment Mode: ' + escapeHtml(String(o.payment_mode || '').toUpperCase()) + '</div>' +
        (o.status === 'Voided' ? '<div>VOIDED</div>' : '') +
        (receiptCompany.footer ? '<div>' + escapeHtml(receiptCompany.footer) + '</div>' : '') +
      '</div>';
    new bootstrap.Modal(document.getElementById('receiptModal')).show();
  };
</script>
@endpush
